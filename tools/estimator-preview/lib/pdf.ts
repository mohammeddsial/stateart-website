'use client';

import type { Card, Quote, Selection } from './types';

const navy = '#10234a';
const slate = '#485c78';
const rule = '#d9e2ee';
const white = '#ffffff';
const cmy = ['#00aeef', '#ec008c', '#ffe600'];
const money = new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

// Keep visitor-entered information on its own labelled line. Never put it in filenames or metadata.
function clean(value: string) {
  return value.normalize('NFC')
    .replace(/[\p{Cc}\u200b\u200e\u200f\u202a-\u202e\u2066-\u2069\ufeff]/gu, ' ')
    .replace(/\s+/g, ' ').trim().slice(0, 512);
}

export async function downloadQuote(
  card: Card,
  selection: Selection,
  quote: Quote,
  contact?: { name: string; contact: string }
): Promise<void> {
  const service = card.services.find(s => s.id === selection.service);
  const material = service?.materials.find(m => m.id === selection.material);
  const fixed = service?.pricingModel === 'FIXED_DESIGN';
  const sheet = service?.pricingModel === 'SHEET_BASED';
  const amounts = [quote.base, quote.extras, quote.design, quote.tax, quote.total, quote.unit, card.tax];
  if (quote.error || !service || (!fixed && !material) ||
      !Number.isSafeInteger(selection.quantity) || selection.quantity < 1 ||
      !Number.isSafeInteger(card.validDays) || card.validDays < 1 || card.validDays > 365 ||
      amounts.some(n => !Number.isFinite(n) || n < 0)) {
    throw new Error('Please review the estimate before downloading.');
  }
  const addons = selection.addons.map(id => {
    const addon = service.addons.find(a => a.id === id);
    if (!addon) throw new Error('Please review the selected add-ons.');
    return clean(addon.name);
  });
  const details: [string, string][] = [];
  if (contact?.name.trim()) details.push(['Prepared for', clean(contact.name)]);
  if (contact?.contact.trim()) details.push(['Contact', clean(contact.contact)]);
  const unit = clean(service.unitLabel || 'unit');
  const factors = service.factors ?? [];
  const multipliers = selection.factors ?? [];
  if (multipliers.length !== factors.length || multipliers.some(n => !Number.isSafeInteger(n) || n < 1)) {
    throw new Error('Please check the service quantities.');
  }
  details.push(['Service', clean(service.name)],
    [clean(service.quantityLabel || 'Quantity'), selection.quantity.toLocaleString('en-US')]);
  factors.forEach(({label}, i) => {
    details.push([clean(label), multipliers[i].toLocaleString('en-US')]);
  });
  if (factors.length) {
    const counts = [selection.quantity, ...multipliers];
    const total = fixed && quote.usage ? clean(quote.usage) : counts.reduce((a,b) => a * b).toLocaleString('en-US');
    details.push(['Billable units', counts.map(n => n.toLocaleString('en-US')).join(' x ') + ' = ' + total]);
  }
  if (!fixed) {
    if (!sheet || selection.size === 'Custom') {
      if (![selection.width, selection.height].every(n => Number.isFinite(n) && n > 0)) {
        throw new Error('Please check the custom dimensions.');
      }
    }
    if (sheet && !(selection.size === 'Custom' && (service.widthLabel || service.heightLabel))) {
      details.push(['Size', selection.size === 'Custom' ?
        'Custom / ' + selection.width + ' x ' + selection.height + ' mm' : clean(selection.size)]);
    } else {
      const lengthUnit = sheet ? 'mm' : service.dimensionUnit || 'ft';
      details.push([clean(service.widthLabel || 'Width'), selection.width + ' ' + lengthUnit],
        [clean(service.heightLabel || 'Height'), selection.height + ' ' + lengthUnit]);
    }
    details.push(['Material', clean(material!.name)]);
    if (sheet) details.push(['Print sides', selection.double ? 'Double-sided' : 'Single-sided']);
  }
  if (quote.process) details.push(['Process', clean(quote.process)]);
  if (quote.usage && !(fixed && factors.length)) details.push(['Usage', clean(quote.usage)]);
  details.push(['Add-ons', addons.join(', ') || 'None']);

  const { jsPDF } = await import('jspdf');
  const doc = new jsPDF({ format: 'a4', unit: 'pt', compress: true, putOnlyUsedFonts: true });
  const width = doc.internal.pageSize.getWidth();
  const height = doc.internal.pageSize.getHeight();
  const left = 42, right = width - left, body = right - left, valueX = left + 145;
  const today = new Date();
  const until = new Date(today);
  until.setDate(today.getDate() + card.validDays);
  const date = new Intl.DateTimeFormat('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
  const stamp = date.format(today);
  doc.setProperties({ title: 'Stateart | Provisional quote', author: 'Stateart' });

  function text(value: string, x: number, y: number, size = 10, bold = false, colour = navy, end = false) {
    doc.setFont('helvetica', bold ? 'bold' : 'normal').setFontSize(size).setTextColor(colour);
    doc.text(value, x, y, { align: end ? 'right' : 'left' });
  }
  function line(y: number) {
    doc.setDrawColor(rule).setLineWidth(0.65).line(left, y, right, y);
  }
  let y = 0;
  function header() {
    doc.setFillColor(navy).rect(0, 0, width, 118, 'F');
    cmy.forEach((colour, i) => doc.setFillColor(colour).rect(i * width / 3, 118, width / 3, 4, 'F'));
    text('STATEART', left, 36, 16, true, white);
    text('Provisional quote', left, 77, 26, true, white);
    text('SAMPLE PRICING', left, 99, 9, true, cmy[2]);
    text('ISSUED', right - 103, 48, 8, true, '#bdcee7', true);
    text(stamp, right, 48, 11, true, white, true);
    text('VALID UNTIL', right - 103, 72, 8, true, '#bdcee7', true);
    text(date.format(until), right, 72, 11, true, white, true);
    y = 155;
  }
  function space(points: number) {
    if (y + points <= height - 68) return;
    doc.addPage();
    header();
  }
  header();
  text('Project details', left, y, 15, true);
  y += 16;
  line(y);
  y += 18;

  // jsPDF's built-in fonts lack Urdu glyphs. Render mixed-script fields using
  // the device's fonts, keeping the rest of the document searchable.
  function renderValue(value: string) {
    if (/^[\x20-\x7e\u00a0-\u00ff]+$/.test(value)) {
      text(value, valueX, y, 10.5);
      return;
    }
    const canvas = document.createElement('canvas');
    canvas.width = Math.ceil((right - valueX) * 3);
    canvas.height = 60;
    const ctx = canvas.getContext('2d');
    if (!ctx) throw new Error('Unable to render this name in the PDF.');
    ctx.font = '32px Arial, sans-serif';
    ctx.textAlign = 'left';
    ctx.fillStyle = navy;
    ctx.fillText(value, 0, 41, canvas.width);
    doc.addImage(canvas, 'PNG', valueX, y - 13.5, right - valueX, 20);
  }
  for (const [label, value] of details) {
    doc.setFont('helvetica', 'normal').setFontSize(10.5);
    const rows: string[] = doc.splitTextToSize(value || '-', right - valueX - 6);
    const labels: string[] = doc.splitTextToSize(label, valueX - left - 12);
    for (let index = 0; index < Math.max(rows.length, labels.length); index++) {
      space(20);
      if (labels[index]) text(labels[index], left, y, 10, false, slate);
      if (rows[index]) renderValue(rows[index]);
      y += 19;
    }
    line(y - 10);
    y += details.length > 11 ? 5 : 8;
  }

  const charges: [string, number][] = [[fixed ? 'Service fee' : 'Production', quote.base]];
  if (quote.extras || selection.addons.some(id => id !== 'design')) charges.push(['Add-ons', quote.extras]);
  if (quote.design || selection.addons.includes('design')) charges.push(['Design service', quote.design]);
  charges.push(['Tax (' + card.tax + '%)', quote.tax]);
  space(159 + charges.length * 21);
  y += 10;
  text('Price breakdown', left, y, 15, true);
  text('AMOUNT IN PKR', right, y, 9, true, slate, true);
  y += 13;
  line(y);
  for (const [label, amount] of charges) {
    y += 21;
    text(label, left, y, 10.5, false, slate);
    text(money.format(amount), right, y, 11, true, navy, true);
  }
  y += 16;
  doc.setFillColor(navy).roundedRect(left, y, body, 58, 6, 6, 'F');
  text('Estimated total', left + 14, y + 23, 13, true, white);
  text('PKR ' + money.format(quote.unit) + ' per ' + unit, left + 14, y + 42, 10, false, '#d8e6fa');
  text('PKR ' + money.format(quote.total), right - 14, y + 36, 19, true, white, true);
  y += 82;
  text('Sample rates only', left, y, 10, true);
  text('This estimate uses sample prices. Stateart must confirm your specifications and final price', left, y + 15, 10, false, slate);
  text('before you place an order or make a payment.', left, y + 28, 10, false, slate);

  const pages = doc.getNumberOfPages();
  for (let page = 1; page <= pages; page++) {
    doc.setPage(page);
    line(height - 54);
    text('Stateart  /  Lahore, Pakistan', left, height - 34, 9, true);
    text('stateart.pk', left + 145, height - 34, 9, false, slate);
    text('Page ' + page + ' of ' + pages, right, height - 34, 9, false, slate, true);
  }
  doc.save('Stateart-sample-quote-' + stamp.replaceAll(' ', '-') + '.pdf');
}
