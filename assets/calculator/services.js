// A configured rate is a fallback, never a value in an editable field or saved draft.
function createQuotePricing() {
  const units = {sq_ft:'sq ft', sq_m:'m²', unit:'unit'};
  const demo = 'DEMO ONLY - not a quotation';
  const format = value => value.toLocaleString('en-PK', value < 0.01
    ? {maximumSignificantDigits:4} : {maximumFractionDigits:2});
  let config;
  function rate(slug, manual, billingUnit, lang, hint) {
    const item = config?.rates?.[slug];
    const supplied = manual !== '' && manual != null;
    const source = supplied ? 'customer' : config?.mode;
    const base = supplied ? billingUnit : units[item?.unit];
    const value = supplied ? Number(manual) : item?.rate;
    hint.hidden = true;
    hint.textContent = '';
    if (!['customer','sample','live'].includes(source) || !base || !Number.isFinite(value) ||
        value <= 0 || (base === 'unit') !== (billingUnit === 'unit')) return null;
    // Use the exact configured rate. Convert the unrounded measured area, not the price.
    const factor = base === billingUnit ? 1 : base === 'm²' ? 0.3048 ** 2 : 1 / 0.3048 ** 2;
    const price = 'Rs ' + value + '/' + base;
    const sample = source === 'sample';
    const notice = sample ? demo + ' · ' : '';
    hint.hidden = supplied;
    hint.classList.toggle('demo',sample);
    if (!supplied) hint.textContent = notice + 'Rate ' + price;
    return quantity => {
      const total = 'Rs ' + format(quantity * factor * value);
      const label = supplied ? 'Customer estimate' : sample ? 'Sample estimate' : 'Estimated total';
      const local = lang === 'ur' ? (supplied ? 'Aap ka andaza' : 'Kul andaza') : label;
      return {
        amount:notice + total,
        display:notice + local + ' · ' + total,
        summary:notice + label + ': ' + total + ' at ' + price
      };
    };
  }
  return {rate, set: data => {config = data;}};
}

// Each calculator describes the measurements needed for one quote.
function createServicePlanner(pricing = createQuotePricing()) {
  const byId = id => document.getElementById(id);
  const form = byId('projectFields');
  const picker = byId('service');
  const count = (name, label, initial = '') => ({name, label, type:'count', initial});
  const size = (name, label) => ({name, label, type:'size'});
  const option = (name, label, choices) => ({name, label, choices});
  const text = (name, label) => ({name, label, type:'text'});
  const width = size('width', 'Width|Chaurai');
  const height = size('height', 'Height|Unchai');
  const depth = size('depth', 'Depth|Gehrai');
  const qty = count('qty', 'Quantity|Tadaad', 1);
  const material = text('material', 'Material or finish|Material ya finish');
  const date = {name:'date', label:'Event date|Event ki tareekh', type:'date'};
  const city = text('city', 'City or venue|Shehar ya jagah');
  const lights = option('lighting','Lighting|Roshni',['Decide later|Baad mein','Yes|Haan','No|Nahin']);
  const standFields = [width, depth, qty, option('sides','Open sides|Khuli tarafain',['1','2','3','4']),
    {...height, optional:true},lights, text('extras','Screens, furniture or storage|Screens, furniture ya store'),date,city];
  const boardFields = [width,height,qty,material,lights];
  const outdoorFields = [width,height,count('qty','Printed faces|Printed sides',1),
    count('days','Campaign days|Kitne din',1),city];
  const area = (name, result, fields, unit = 'ft') => ({
    name, result, fields, unit,
    calculate: v => v.width * (v.depth ?? v.height) * v.qty
  });
  const pieces = (name, result, fields, calculate) => ({name, result, fields, calculate});
  const awards = (name, result) => pieces(name,result,[
    count('groups','Categories|Qismein',1), count('per','Pieces per category|Har qism ke pieces'),
    text('finish','Size and material|Size aur material'),text('engraving','Engraving details|Likhai ki tafseel')
  ], v => v.groups * v.per);
  const catalog = {
    flex: {name:'Flex printing|Flex printing'},
    smd: {name:'SMD screens|SMD screens'},
    printing: pieces('Printing|Printing','Printed pieces|Kul prints',[
      count('designs','Designs|Kitne designs',1), count('copies','Copies per design|Har design ki copies'),
      text('format','Paper size and stock|Kaghaz ka size aur qisam'),
      option('sides','Print sides|Print ki tarafain',['Single-sided|Aik taraf','Double-sided|Dono taraf'])
    ], v => v.designs * v.copies),
    signage: area('Signage|Sign boards','Sign face area|Board ka raqba',boardFields),
    '3d-sign-boards': area('3D sign boards|3D sign boards','Fascia area|Board ka raqba',boardFields),
    'outdoor-advertising': area('Outdoor advertising|Outdoor ishtihar','Artwork area|Print ka raqba',outdoorFields),
    'billboard-advertising': area('Billboard advertising|Billboard ishtihar','Billboard face area|Billboard ka raqba',outdoorFields),
    'vehicle-branding': area('Vehicle branding|Gaari ki branding','Panel area|Panel ka raqba',
      [width,height,count('qty','Matching panels|Aik size ke panels',1), text('vehicle','Vehicle model|Gaari ka model')]),
    branding: pieces('Branding|Branding','Brand assets|Kul designs',[
      count('brands','Brands|Kitne brands',1),count('items','Designs per brand|Har brand ke designs'),
      text('itemsList','Items to design|Kin cheezon ka design')
    ], v => v.brands * v.items),
    'retail-branding': pieces('Retail branding|Dukaan ki branding','Shelf strips|Kul shelf strips',[
      count('shops','Outlets|Dukaanain'),count('shelves','Shelves per outlet|Har dukaan ke shelves'),
      count('strips','Strips per shelf|Har shelf ki strips',1)
    ], v => v.shops * v.shelves * v.strips),
    'project-execution': pieces('Project execution|Project ka kaam','Crew days|Kul team din',[
      count('sites','Sites|Jagahain'),count('days','Days per site|Har jagah ke din'),
      count('teams','Crews per site|Har jagah ki teams',1),city
    ],v => v.sites * v.days * v.teams),
    'events-stages': area('Events & stages|Events aur stage','Stage floor area|Stage ka raqba',
      [width,depth,qty,lights,text('backdrop','Backdrop size|Backdrop ka size'),date,city]),
    'exhibition-stands': area('Exhibition stands|Numaishi stands','Stand floor area|Stand ka raqba',standFields,'m'),
    'exhibition-stall-fabrication': area('Exhibition stall fabrication|Stall ki tayyari','Stall floor area|Stall ka raqba',standFields,'m'),
    'interiors-fit-outs': area('Interiors & fit-outs|Andar ki sajawat','Floor area|Farsh ka raqba',
      [width,depth,count('qty','Matching rooms|Aik size ke kamray',1),material,city]),
    'architectural-models': {
      name:'Architectural models|Imarat ke models', result:'Model footprint|Model ka size', unit:'m',
      fields:[size('width','Actual width|Asal chaurai'),size('depth','Actual depth|Asal gehrai'),
        count('scale','Scale 1 to|Scale 1 se',100),lights],
      calculate:v => v.width * v.depth / (v.scale ** 2)
    },
    'sculptures-monuments': area('Sculptures & monuments|Mujasmay aur yadgarain','Base footprint|Bunyaad ka raqba',
      [size('width','Base width|Bunyaad ki chaurai'),size('depth','Base depth|Bunyaad ki gehrai'),height,qty,material]),
    'festive-decor': pieces('Festive & Ramadan decor|Tehwar aur Ramadan ki sajawat','Decor pieces|Sajawat ke pieces',[
      count('zones','Display areas|Jagahain'),count('pieces','Pieces per area|Har jagah ke pieces'),city,date
    ], v => v.zones * v.pieces),
    'corporate-gifts': pieces('Corporate gifts & awards|Tohfay aur awards','Gift items|Kul tohfay',[
      count('sets','Gift sets|Kitne sets'),count('items','Items per set|Har set ki cheezain',1),
      text('product','Products and logo|Cheezain aur logo')
    ], v => v.sets * v.items),
    packaging: {
      name:'Packaging design|Packaging design', result:'Box surface area|Dabbay ki satah',unit:'cm',
      fields:[size('length','Length|Lambai'),width,height,qty,material],
      note:'Six faces only. Allow extra stock for flaps, seams and waste.|Sirf 6 satahain. Flaps, jor aur zaya honay wala material alag hai.',
      calculate:v => 2 * (v.length * v.width + v.length * v.height + v.width * v.height) * v.qty
    },
    'custom-calligraphy': area('Custom Calligraphy|Khattati','Artwork area|Khattati ka raqba',[width,height,qty,material],'in'),
    medals:awards('Medals|Medals','Total medals|Kul medals'),
    albums:pieces('Albums|Albums','Total spreads|Kul spreads',[
      count('albums','Albums|Kitne albums'),count('spreads','Spreads per album|Har album ke spreads'),
      text('format','Page size and cover|Page ka size aur cover')
    ],v => v.albums * v.spreads),
    trophies:awards('Trophies|Trophies','Total trophies|Kul trophies'),
    lights:pieces('Lights|Lights','Light fittings|Kul lights',[
      count('zones','Zones|Jagahain'),count('fixtures','Lights per zone|Har jagah ki lights'),
      text('spec','Light type and wattage|Light ki qisam aur watts')
    ],v => v.zones * v.fixtures),
    flags:area('Flags|Jhande','Fabric area|Kapray ka raqba',[width,height,qty,
      option('pole','Pole|Danda',['Flag only|Sirf jhanda','Include pole|Danday ke saath']),material])
  };
  const parent = {
    '3d-sign-boards':'signage', 'exhibition-stall-fabrication':'exhibition-stands',
    'billboard-advertising':'outdoor-advertising', 'vehicle-branding':'outdoor-advertising',
    'retail-branding':'branding'
  };
  const metres = {ft:0.3048, m:1, cm:0.01, in:0.0254};
  const languages = (text, lang) => {
    const [english, roman] = text.split('|');
    return lang === 'ur' && roman ? roman : english;
  };
  const format = value => value.toLocaleString('en-PK', value < 0.01
    ? {maximumSignificantDigits:4} : {maximumFractionDigits:2});
  const drafts = new Map();
  let selected, unit, language, summary;
  const label = text => languages(text, language);

  function render(slug, lang) {
    language = lang;
    const spec = catalog[slug];
    picker.replaceChildren();
    for (const [key, item] of Object.entries(catalog)) {
      picker.add(new Option(label(item.name), key));
    }
    picker.value = slug;
    if (!spec.calculate) return;
    selected = slug;
    const saved = drafts.get(slug) || {};
    unit = saved.unit || spec.unit;
    form.replaceChildren();
    byId('projectTitle').textContent = label(spec.name);
    byId('measure').hidden = !spec.unit;
    if (spec.unit) byId('unit').value = unit;
    const fields = [...spec.fields];
    const rateUnit = unit === 'ft' || unit === 'in' ? 'sq ft' : 'm²';
    fields.push({name:'rate',type:'rate',optional:true,
      label:spec.unit ? 'Your rate per '+rateUnit+' (Rs)|Aap ka rate fi '+rateUnit+' (Rs)' : 'Your unit rate (Rs)|Aap ka fi unit rate (Rs)'});
    for (const field of fields) {
      const wrap = document.createElement('label');
      wrap.className = field.type === 'text' || field.type === 'rate' ? 'f full' : 'f';
      const caption = document.createElement('span');
      let title = label(field.label);
      if (field.type === 'size') title += ' (' + unit + ')';
      const control = document.createElement(field.choices ? 'select' : 'input');
      control.name = field.name;
      if (field.choices) {
        field.choices.forEach((choice,index) => control.add(new Option(label(choice),index)));
      } else if (field.type === 'text' || field.type === 'date') {
        control.type = field.type;
        control.maxLength = 60;
      } else {
        const integer = field.type === 'count';
        control.type = 'number';
        control.inputMode = integer ? 'numeric' : 'decimal';
        control.min = integer ? '1' : '0.000001';
        control.max = field.type === 'rate' ? '1000000000' : '1000000';
        control.step = integer ? '1' : 'any';
        control.required = !field.optional;
      }
      if (!control.required && !field.choices) title += label(' (optional)| (ikhtiyari)');
      caption.textContent = title;
      if (field.name in saved) control.value = saved[field.name];
      else if (field.initial) control.value = field.initial;
      wrap.append(caption,control);
      form.append(wrap);
    }
    update();
  }

  function update() {
    const spec = catalog[selected];
    const values = Object.fromEntries(new FormData(form));
    drafts.set(selected,{...values,unit,original:drafts.get(selected)?.original || {}});
    const result = byId('projectResult');
    const details = byId('breakdown');
    const cost = byId('estimateCost');
    const prompt = byId('plannerHint');
    const imperial = unit === 'ft' || unit === 'in';
    const billingUnit = spec.unit ? (imperial ? 'sq ft' : 'm²') : 'unit';
    const estimate = pricing.rate(selected,values.rate,billingUnit,language,byId('projectRateHint'));
    const valid = Array.from(form.elements).every(input => input.validity.valid);
    summary = '';
    result.hidden = !valid;
    prompt.hidden = valid;
    byId('share').disabled = !valid;
    if (!valid) {
      prompt.textContent = label('Fill in the required measurements or quantities to see your result. Use whole numbers for counts.|Nateeja dekhne ke liye size ya tadaad likhein. Tadaad poore adad mein likhein.');
      return;
    }
    const numbers = {};
    const lines = [languages(spec.name,'en')];
    for (const field of spec.fields) {
      let value = values[field.name];
      if (!value) continue;
      if (field.choices) value = languages(field.choices[value],'en');
      if (field.type === 'size' || field.type === 'count') numbers[field.name] = Number(value);
      lines.push(languages(field.label,'en') + ': ' + value + (field.type === 'size' ? ' ' + unit : ''));
    }
    const total = spec.calculate(numbers);
    const areaM = spec.unit ? total * metres[unit] ** 2 : null;
    const areaFt = areaM / metres.ft ** 2;
    const billingQuantity = spec.unit ? (imperial ? areaFt : areaM) : total;
    let main = format(total);
    const extra = [];
    if (spec.unit) {
      main = format(billingQuantity) + ' ' + billingUnit;
      extra.push(imperial ? format(areaM) + ' m²' : format(areaFt) + ' sq ft');
      if (numbers.qty > 1) extra.push(format(billingQuantity/numbers.qty) + ' ' + billingUnit + label(' each| fi piece'));
      if (numbers.scale) {
        const cm = metres[unit] * 100 / numbers.scale;
        extra.push(format(numbers.width * cm) + ' × ' + format(numbers.depth * cm) + ' cm');
      }
    } else {
      extra.push(spec.fields.filter(field => field.type === 'count').map(field => numbers[field.name]).join(' × '));
    }
    byId('resultLabel').textContent = label(spec.result);
    byId('totalValue').textContent = main;
    details.textContent = extra.join(' · ');
    lines.push(languages(spec.result,'en') + ': ' + main + ' (' + extra.join(', ') + ')');
    cost.hidden = !estimate;
    if (estimate) {
      const price = estimate(billingQuantity);
      cost.textContent = price.display;
      lines.push(price.summary);
    }
    byId('resultNote').textContent = label(spec.note || 'Stateart confirms the final price after reviewing your brief.|Stateart aap ki tafseel dekh kar aakhri qeemat bataye ga.');
    summary = lines.join('\n');
  }

  byId('unit').onchange = event => {
    const next = event.target.value;
    const saved = drafts.get(selected);
    // Convert directly from the last typed value so unit toggles never compound rounding.
    const basis = u => ['ft','in'].includes(u) ? metres.ft : 1;
    const convert = (key, factor) => {
      if (!saved[key]) return;
      const original = saved.original[key] ??= {unit, value:saved[key]};
      saved[key] = original.unit === next ? original.value :
        String(Number((original.value * factor(original.unit)).toPrecision(8)));
    };
    convert('rate', from => (basis(next) / basis(from)) ** 2);
    for (const field of catalog[selected].fields) {
      if (field.type === 'size') convert(field.name, from => metres[from] / metres[next]);
    }
    saved.unit = next;
    render(selected,language);
  };
  form.addEventListener('input',event => {
    delete drafts.get(selected).original[event.target.name];
    update();
  });
  form.addEventListener('submit',event => event.preventDefault());
  return {
    render,
    update,
    has: slug => Object.hasOwn(catalog,slug),
    brief() {
      if (!form.reportValidity() || !summary) return null;
      return {type:languages(catalog[parent[selected] || selected].name,'en'),summary};
    }
  };
}
