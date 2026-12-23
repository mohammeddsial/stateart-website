// Printing has its own product specifications and estimate source. Generic
// printing and the other service planners keep their existing forms and rates.
window.createPrintProducts = function createPrintProducts({form, onRefresh, pricing}) {
  const {products, fields} = window.stateartPrintCatalog;
  const byId = id => document.getElementById(id);
  const element = (tag, className, text) => {
    const node = document.createElement(tag);
    if (className) node.className = className;
    if (text != null) node.textContent = text;
    return node;
  };
  const labels = {
    product: ['Print product', 'Kya chapwana hai?', 'کیا چھپوانا ہے؟'],
    general: ['General printing', 'Aam printing', 'عام پرنٹنگ'],
    designs: ['Designs', 'Kitne designs', 'ڈیزائن کی تعداد'],
    copies: ['Copies per design', 'Har design ki copies', 'فی ڈیزائن تعداد'],
    rate: ['Your rate per finished item (Rs, optional)', 'Har tayyar piece ka rate (Rs, ikhtiyari)', 'آپ کا فی تیار شدہ عدد ریٹ (روپے، اختیاری)'],
    total: ['Total quantity', 'Kul tadaad', 'کل تعداد'],
    quote: ['Request a price for this specification.', 'Is tafseel ke mutabiq qeemat poochhein.', 'ان تفصیلات کے مطابق قیمت معلوم کریں۔'],
    pending: ['Checking prices…', 'Rate dekh rahe hain…', 'قیمت معلوم کر رہے ہیں…'],
    estimate: ['Estimated total', 'Kul andaza', 'تخمینی لاگت'],
    manual: ['Your estimate', 'Aap ka andaza', 'آپ کا تخمینہ'],
    manualNote: ['Calculated using your unit rate.', 'Aap ke diye hue rate par hisaab.', 'حساب آپ کے درج کردہ ریٹ پر ہے۔'],
    note: ['Stateart confirms the final price after reviewing your specifications.', 'Stateart tafseel dekh kar aakhri qeemat bataye ga.', 'اسٹیٹ آرٹ تفصیلات دیکھ کر حتمی قیمت بتائے گا۔'],
    each: ['Per item', 'Fi piece', 'فی عدد'],
    amount: ['Total', 'Kul', 'مجموعہ'],
    compare: ['Compare quantities', 'Tadaad ka muqabla', 'مختلف تعداد کا موازنہ'],
    lower: ['Lower total', 'Kam kul qeemat', 'کم مجموعی قیمت'],
    pick: ['Set copies per design', 'Har design ki tadaad chunein', 'فی ڈیزائن تعداد منتخب کریں'],
    invalid: ['Enter whole numbers from 1 to 1,000,000.', '1 se 1,000,000 tak poore adad likhein.', '1 سے 10 لاکھ تک پورے عدد لکھیں۔'],
    limit: ['Choose up to 1,000,000 items in total.', 'Kul tadaad 10 lakh se zyada na ho.', 'کل تعداد 10 لاکھ سے زیادہ نہ ہو۔'],
    invalidRate: ['Enter a positive unit rate or leave it blank.', 'Rate zero se zyada likhein ya khali chorein.', 'ریٹ صفر سے زیادہ درج کریں یا خانہ خالی چھوڑ دیں۔'],
    print: ['Print / Save PDF', 'Print / PDF save karein', 'پرنٹ کریں یا پی ڈی ایف محفوظ کریں'],
    sheet: ['Print specifications', 'Printing ki tafseel', 'پرنٹنگ کی تفصیلات']
  };
  let locale = 0;
  const t = key => labels[key][locale];
  const format = new Intl.NumberFormat('en-PK', {maximumFractionDigits:2});
  const currency = value => 'Rs ' + (value > 0 && value < 0.01
    ? value.toLocaleString('en-PK',{maximumSignificantDigits:3}) : format.format(value));
  const unitCost = value => 'Rs ' + value.toLocaleString('en-PK',{maximumFractionDigits:8});
  const limit = 1000000;
  const comparison = key => {
    if (['letterhead','notepad','bill-book'].includes(key)) return [10,20,50];
    if (['diary','catalogue','booklet','calendar'].includes(key)) return [50,100,500];
    return [500,1000,5000];
  };
  const drafts = new Map();
  const requested = new URLSearchParams(location.search).get('product');
  let product = Object.hasOwn(products, requested) ? requested : requested==='general'?'general':'flyer';
  let mounted = false;
  const active = () => mounted && product !== 'general';

  const picker = element('label','f pp-picker');
  const caption = element('span');
  const select = element('select');
  select.id = 'printProduct';
  picker.append(caption,select);
  const inputs = element('form');
  inputs.id = 'printFields';
  inputs.autocomplete = 'off';
  const preview = element('div','pp-preview');
  const graphic = element('div','pp-art');
  graphic.setAttribute('aria-hidden','true');
  const description = element('div','pp-description');
  preview.append(graphic,description);
  const hint = element('p','pp-error');
  hint.setAttribute('role','alert');
  hint.id = 'printError';
  const output = element('section','card pp-results');
  output.id = 'printResult';
  const receipt = element('div','pp-paper');
  const headline = element('div','pp-headline');
  headline.setAttribute('role','status');
  const table = element('table','pp-table');
  const note = element('p','pp-note');
  output.append(receipt,headline,table,note);
  const panel = element('div','pp-panel');
  panel.append(preview,inputs,hint);
  form.before(picker,panel);
  form.parentElement.after(output);
  picker.hidden = panel.hidden = output.hidden = hint.hidden = true;
  const generic = [form,byId('projectRateHint'),byId('plannerHint'),byId('projectResult')];
  let original;
  let lookup;
  function cancelLookup() {
    lookup?.abort();
    lookup = null;
  }

  function syncProduct() {
    const url = new URL(location.href);
    const switcher = byId('calcLocale');
    const dest = switcher && new URL(switcher.href);
    for (const link of [url,dest]) {
      if (!link) continue;
      if (mounted) link.searchParams.set('product', product);
      else link.searchParams.delete('product');
    }
    if (switcher) switcher.href = dest.href;
    if (url.href !== location.href) history.replaceState(history.state,'',url);
  }

  // Input drafts never enter URLs or persistent storage.
  function mount() {
    cancelLookup();
    summary = '';
    panel.hidden = !active();
    hint.hidden = output.hidden = true;
    if (!active()) {
      if (original) generic.forEach((el,i) => {el.hidden = original[i];});
      original = null;
      return;
    }
    original ??= generic.map(el => el.hidden);
    generic.forEach(el => {el.hidden = true;});
    const draft = drafts.get(product) || {};
    inputs.replaceChildren();
    const field = (name, title, control, initial) => {
      const label = element('label','f');
      control.name = name;
      control.value = draft[name] ?? initial;
      label.append(element('span','',title),control);
      inputs.append(label);
      return label;
    };
    const spec = products[product];
    for (const [key,options] of Object.entries(spec.fields)) {
      const menu = element('select');
      for (const option of options) menu.add(new Option(fields[key].options[option][locale],option));
      const preset = product==='flyer' ? {size:'a4',stock:'art',gsm:'150',sides:'two',finish:'matte'} : {};
      field(key, fields[key].label[locale], menu, preset[key] || options[0]);
    }
    const counts = element('div','pp-quantity');
    for (const key of ['designs','copies']) {

      const number = element('input');
      number.type = 'number';
      number.inputMode = 'numeric';
      number.step = '1';
      number.min = '1';
      number.max = String(limit);
      number.required = true;
      number.setAttribute('aria-describedby','printError');
      const initial = key === 'designs' ? '1' : comparison(product)[1];
      counts.append(field(key,t(key),number,initial));
    }
    inputs.append(counts);

  }

  function render(lang) {
    locale = lang === 'ur-PK' ? 2 : lang === 'ur' ? 1 : 0;
    mounted = true;
    picker.hidden = false;
    caption.textContent = t('product');
    select.replaceChildren(new Option(t('general'),'general'));
    for (const [key,item] of Object.entries(products)) select.add(new Option(item.label[locale],key));
    select.value = product;
    mount();
    syncProduct();
  }
  function leave() {
    if (!mounted) return;
    mounted = false;
    picker.hidden = true;
    mount();
    syncProduct();
  }
  select.addEventListener('change', () => {
    product = select.value;
    mount();
    syncProduct();
    onRefresh();
  });
  inputs.addEventListener('submit', event => event.preventDefault());
  inputs.addEventListener('input', onRefresh);

  function draw(spec) {
    const title = products[product].label[locale];
    const option = key => fields[key].options[spec[key]][locale];
    const size = fields.size.options[spec.size]?.[0] || '';
    const dimensions = size.match(/([\d.]+) × ([\d.]+)/);
    const ratio = dimensions ? Number(dimensions[1]) / Number(dimensions[2]) : 1/Math.SQRT2;
    const aspect = product === 'envelope' && ratio < 1 ? 1/ratio : ratio;
    const book = ['diary','register','booklet','catalogue','notebook','notepad','bill-book'].includes(product);
    const lined = spec.ruling === 'ruled';
    const sheet = element('div','pp-sheet');
    sheet.style.width = Math.min(100,80 * aspect) + 'px';
    sheet.style.height = Math.min(80,100 / aspect) + 'px';
    sheet.classList.toggle('pp-bound',book);
    sheet.classList.toggle('pp-lined',lined);
    sheet.classList.toggle('pp-grid',spec.ruling === 'grid');
    sheet.classList.toggle('pp-mono',/black|mono|^bw$/.test(spec.ink || ''));
    sheet.classList.toggle('pp-circle',/round|circle/.test(spec.shape || ''));
    sheet.classList.toggle('pp-envelope',product === 'envelope');
    if (spec.fold && !['flat','none'].includes(spec.fold)) {
      const folds = /tri|three|^z|^3/.test(spec.fold) ? [1/3,2/3] : [1/2];
      for (const portion of folds) {
        const crease = element('i');
        crease.style.left = (portion*100) + '%';
        sheet.append(crease);
      }
    }
    graphic.replaceChildren(sheet);
    const detail = ['size','stock','gsm','ink','sides','fold','pages','sheets','sets','binding','shape','finish']
      .filter(key => spec[key] && spec[key] !== 'none').map(key =>
        /^\d+$/.test(option(key)) ? fields[key].label[locale] + ' ' + option(key) : option(key));
    description.replaceChildren(element('strong','',title), element('small','',detail.join(' · ')));
  }

  function compare(job, quotes) {
    const choices = [...new Set([job.copies,...comparison(product),...quotes.map(row=>row.copies)])]
      .filter(n => n * job.designs <= limit).sort((a,b) => a-b);
    table.hidden = choices.length < 2;
    if (table.hidden) return;
    const prices = quotes.length;
    const focused = table.contains(document.activeElement);
    table.replaceChildren(element('caption','',t('compare')));
    const header = table.createTHead().insertRow();
    for (const column of prices ? ['copies','total','each','amount'] : ['copies','total']) {
      const cell = element('th','',t(column));
      cell.scope = 'col';
      header.append(cell);
    }
    const body = table.createTBody();
    for (const copies of choices) {
      const quantity = copies * job.designs;
      const quote = quotes.find(row => row.copies === copies);
      const row = body.insertRow();
      const selected = copies === job.copies;
      const button = element('button','',format.format(copies));
      button.type = 'button';
      button.dataset.copies = copies;
      button.setAttribute('aria-pressed',String(selected));
      button.setAttribute('aria-label',t('pick') + ' ' + format.format(copies));
      button.onclick = () => {
        inputs.elements.copies.value = copies;
        onRefresh();
      };
      const first = element('th');
      first.scope = 'row';
      first.append(button);
      row.append(first);
      row.insertCell().textContent = format.format(quantity);
      if (prices) {
        row.insertCell().textContent = quote ? unitCost(quote.unit) : '—';
        row.insertCell().textContent = quote ? currency(quote.total) : '—';
      }
      if (selected) {
        row.className = 'pp-chosen';
        if (focused) button.focus({preventScroll:true});
      }
    }
  }

  let summary = '';
  function show(job, quotes, pending=false) {
    const {designs,copies,spec} = job;
    const quantity = designs * copies;
    const item = products[product];
    const price = quotes.find(row => row.copies === copies);
    const lang = locale === 2 ? 2 : 0;
    const lines = [(lang ? 'پرنٹنگ' : 'Printing') + ' - ' + item.label[lang]];
    const chosen = element('dl','pp-specs');
    for (const [key,id] of Object.entries(spec)) {
      const field = fields[key];
      const value = field.options[id];
      chosen.append(element('dt','',field.label[locale]),element('dd','',value[locale]));
      lines.push(field.label[lang] + ': ' + value[lang]);
    }
    const breakdown = format.format(designs) + ' × ' + format.format(copies);
    chosen.append(element('dt','',t('designs')), element('dd','',format.format(designs)),
      element('dt','',t('copies')), element('dd','',format.format(copies)));
    receipt.replaceChildren(element('p','pp-brand',lang?'اسٹیٹ آرٹ   /   stateart.pk':'Stateart   /   stateart.pk'),
      element('h2','',t('sheet') + ' · ' + item.label[locale]),chosen);
    const quantityText = index => {
      const unit = item.unit[index];
      const plural = {piece:'pieces',pad:'pads',sheet:'sheets',copy:'copies'};
      return format.format(quantity) + ' ' + (quantity === 1 ? unit : plural[unit] || unit);
    };
    const count = quantityText(locale);
    lines.push(labels.designs[lang]+': '+designs,labels.copies[lang]+': '+copies,(lang?'کل تعداد':'Total quantity')+': '+quantityText(lang));
    const total = element('strong','pp-value',price ? currency(price.total) : count);
    const detail = element('p','pp-detail');
    detail.append(element('bdi','',price ? (locale===2 ? calcNumber(breakdown+' = '+format.format(quantity))+' '+item.unit[locale] : breakdown + ' = ' + count) : calcNumber(breakdown)));
    if (price) {
      total.dir = 'ltr';
      detail.append(' · ' + t('each') + ' ',element('bdi','',unitCost(price.unit)));
      lines.push(price.summary);
    } else {
      lines.push(lang?'قیمت درخواست پر':'Price on request');
    }
    summary = lines.join('\n');
    headline.replaceChildren(element('p','',price ? price.title : t('total')),total,detail);
    output.hidden = false;
    compare(job,quotes);
    const saving = price && quotes.find(row=>row.copies===price.cheaperCopies && row.total<price.total);
    if (saving) {
      const suggestion=element('p','pp-saving',t('lower')+' · '+t('copies')+' ');
      suggestion.append(element('bdi','',format.format(saving.copies)),' · ',element('bdi','',currency(saving.total)));
      headline.append(suggestion);
    }
    const status = pending ? t('pending') : price ? [price.detail,price.note].filter(Boolean).join('\n') : t('quote');
    note.textContent = [status,t('note')].filter(Boolean).join(' ');
  }

  function update() {
    cancelLookup();
    if (!active()) return;
    const values = Object.fromEntries(new FormData(inputs));
    drafts.set(product,values);
    const {designs,copies,...spec} = values;
    draw(spec);
    const count = inputs.elements.copies;
    count.setCustomValidity('');
    const invalid = ['designs','copies'].find(key => !inputs.elements[key].validity.valid);
    const exceeds = !invalid && Number(designs) * Number(copies) > limit;
    const error = invalid === 'rate' ? 'invalidRate' : invalid ? 'invalid' : exceeds ? 'limit' : '';
    if (exceeds) count.setCustomValidity(t('limit'));
    for (const key of ['designs','copies']) {
      inputs.elements[key].setAttribute('aria-invalid',String(!inputs.elements[key].validity.valid));
    }
    hint.hidden = !error;
    hint.textContent = error ? t(error) : '';
    byId('share').disabled = !!error;
    if (error) {
        output.hidden = true;
      summary = '';
      return;
    }
    const job={spec,designs:Number(designs),copies:Number(copies)};
    if (pricing.checking?.()) {
      show(job,[],true);
      return;
    }
    if (pricing.hasProfile?.(product)) {
      const current = lookup = new AbortController();
      // Clear the last amount and brief immediately, before debouncing the lookup.
      show(job,[],true);
      const start = setTimeout(async () => {
        const timeout = setTimeout(() => current.abort(),6000);
        const rows = await pricing.lookup(product,job,current.signal).catch(()=>null);
        clearTimeout(timeout);
        if (lookup !== current || !active()) return;
        lookup = null;
        if (rows) show(job,rows);
        else showSamples(job);
      },180);
      current.signal.addEventListener('abort',()=>clearTimeout(start),{once:true});
      return;
    }
    showSamples(job);
  }

  function showSamples(job) {
    const quantities=[...new Set([job.copies,...comparison(product)])].filter(n=>n*job.designs<=limit);
    const quotes=quantities.map(n=>pricing.print(product,job,n)).filter(Boolean);
    const current=quotes.find(row=>row.copies===job.copies);
    if (current?.cheaperCopies && !quantities.includes(current.cheaperCopies)) {
      const alternative=pricing.print(product,job,current.cheaperCopies);
      if (alternative && alternative.total<current.total) quotes.push(alternative);
    }
    show(job,quotes);
  }

  return {render,update,active,leave,brief() {
    if (!active() || !inputs.reportValidity() || !summary) return null;
    return {type:'Printing',summary};
  }};
};
