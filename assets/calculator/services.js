// Keep quote IDs and summaries in the original language. Only localize controls.
const calcUrdu = document.documentElement.lang === 'ur';
// Isolate equations so Urdu direction never reverses width, height or count.
function calcNumber(value) {
  return document.documentElement.lang === 'ur' ? '\u2066'+value+'\u2069' : value;
}
const calcLabels = {
  "Campaign goal":"مہم کا مقصد","Target audience":"ہدف کے صارفین","Target cities":"مطلوبہ شہر",
  "Campaign duration": "مہم کا دورانیہ", "One day": "ایک دن", "One week": "ایک ہفتہ", "Two weeks": "دو ہفتے", "One month": "ایک ماہ", "Three months": "تین ماہ", "Other duration": "دیگر دورانیہ", "Transit advertising": "ٹرانزٹ ایڈورٹائزنگ", "Newspapers": "اخبارات", "In-store or event": "دکان یا تقریب", "Outdoor comparison": "آؤٹ ڈور ذرائع کا موازنہ", "Route, site or landmark": "راستہ، جگہ یا قریبی نشان", "Billboard and digital screen": "بل بورڈ اور ڈیجیٹل اسکرین", "Digital screen and transit": "ڈیجیٹل اسکرین اور گاڑی پر اشتہار", "Billboard and transit": "بل بورڈ اور گاڑی پر اشتہار", "All three formats": "تینوں ذرائع", "No comparison needed": "موازنہ درکار نہیں", "Compare the rental period with the number of screen plays.": "جگہ کے کرایے کی مدت کا اسکرین پر اشتہار چلنے کی تعداد سے موازنہ کریں۔", "Compare screen hours with vehicle routes and stops.": "اسکرین کے اوقات کا گاڑی کے راستوں اور قیام سے موازنہ کریں۔", "Compare a fixed site with the areas a vehicle covers.": "ایک مقررہ جگہ کا گاڑی کے راستے میں آنے والے علاقوں سے موازنہ کریں۔", "Compare site rent, screen slots and approved vehicle space.": "جگہ کے کرایے، اسکرین کے وقت اور گاڑی کی منظور شدہ جگہ کا موازنہ کریں۔",
  "Preferred channel":"ترجیحی ذریعہ","Outdoor advertising and digital screens":"بل بورڈز اور ڈیجیٹل اسکرینیں",
  "Digital media":"ڈیجیٹل میڈیا","Radio":"ریڈیو","Print media":"پرنٹ میڈیا","Multiple channels":"متعدد ذرائع",
  "Launch date":"مہم شروع کرنے کی تاریخ","Budget in PKR":"بجٹ روپے میں",
  "Project details":"منصوبے کی تفصیلات","Required by":"تکمیل کی تاریخ",
  "Pricing":"قیمت","On request":"درخواست پر",
  "Send your requirements for a custom quotation.":"قیمت معلوم کرنے کے لیے اپنی ضروریات بھیجیں۔",
  "Enter a budget greater than zero or leave it blank.":"صفر سے زیادہ بجٹ درج کریں یا خانہ خالی چھوڑ دیں۔",
  "ft":"فٹ", "in":"انچ", "m":"میٹر", "cm":"سینٹی میٹر", "mm":"ملی میٹر",
  "sq ft":"مربع فٹ", "m²":"مربع میٹر", "screens":"اسکرینیں", "nits":"نٹس",
  "Products per set":"ہر سیٹ کی اشیا","Original specification":"اصل تفصیل","Requested":"مطلوبہ سائز","Screens":"اسکرینوں کی تعداد",
  "Cabinet layout":"کیبنٹ کی ترتیب","Total area":"کل رقبہ","Area per piece":"فی عدد رقبہ",
  "Total frame edge":"فریم کے تمام کناروں کی لمبائی","Aspect ratio":"تناسب","Viewing distance":"دیکھنے کا فاصلہ",
  "Typical brightness":"عمومی چمک","Stateart Smart Estimator":"اسٹیٹ آرٹ اسمارٹ ایسٹیمیٹر",
  "Width": "چوڑائی",
  "Height": "اونچائی",
  "Depth": "گہرائی",
  "Quantity": "تعداد",
  "Material or finish": "مواد یا فنشنگ",
  "Event date": "تقریب کی تاریخ",
  "City or venue": "شہر یا مقام",
  "Lighting": "روشنی",
  "Decide later": "بعد میں طے کریں گے",
  "Yes": "ہاں",
  "No": "نہیں",
  "Open sides": "کھلی سمتیں",
  "Screens, furniture or storage": "اسکرینیں، فرنیچر یا سامان رکھنے کی جگہ",
  "Printed faces": "چھپنے والے رخ",
  "Campaign days": "مہم کے دن",
  "Categories": "زمرے",
  "Pieces per category": "ہر زمرے میں تعداد",
  "Size and material": "سائز اور مواد",
  "Engraving details": "کندہ کرنے کی تفصیل",
  "Flex printing": "فلیکس پرنٹنگ",
  "SMD screens": "ایس ایم ڈی اسکرینیں",
  "Printing": "پرنٹنگ",
  "Printed pieces": "چھپنے والی کل تعداد",
  "Designs": "ڈیزائن",
  "Copies per design": "فی ڈیزائن کاپیاں",
  "Paper size and stock": "کاغذ کا سائز اور قسم",
  "Print sides": "پرنٹنگ کے رخ",
  "Single-sided": "ایک طرف",
  "Double-sided": "دونوں طرف",
  "Signage": "سائن بورڈ",
  "Sign face area": "بورڈ کا سامنے کا رقبہ",
  "3D sign boards": "تھری ڈی سائن بورڈ",
  "Fascia area": "سامنے کا رقبہ",
  "Outdoor advertising": "بیرونی اشتہارات",
  "Artwork area": "ڈیزائن کا رقبہ",
  "Billboard advertising": "بل بورڈ اشتہارات",
  "Billboard face area": "بل بورڈ کا سامنے کا رقبہ",
  "Vehicle branding": "گاڑیوں کی برانڈنگ",
  "Panel area": "پینل کا رقبہ",
  "Matching panels": "ایک جیسے پینل",
  "Vehicle model": "گاڑی کا ماڈل",
  "Branding": "برانڈنگ",
  "Brand assets": "برانڈ کے لیے ڈیزائن",
  "Brands": "برانڈ",
  "Designs per brand": "فی برانڈ ڈیزائن",
  "Items to design": "ڈیزائن کی جانے والی اشیا",
  "Retail branding": "دکانوں کی برانڈنگ",
  "Shelf strips": "شیلف کی پٹیاں",
  "Outlets": "دکانیں",
  "Shelves per outlet": "فی دکان شیلف",
  "Strips per shelf": "فی شیلف پٹیاں",
  "Project execution": "منصوبے کی تکمیل",
  "Crew days": "ٹیموں کے مجموعی دن",
  "Sites": "مقامات",
  "Days per site": "ہر مقام پر دن",
  "Crews per site": "ہر مقام پر ٹیمیں",
  "Events & stages": "تقریبات اور اسٹیج",
  "Stage floor area": "اسٹیج کے فرش کا رقبہ",
  "Backdrop size": "پس منظر کا سائز",
  "Exhibition stands": "نمائشی اسٹینڈ",
  "Stand floor area": "اسٹینڈ کے فرش کا رقبہ",
  "Exhibition stall fabrication": "نمائشی اسٹال کی تیاری",
  "Stall floor area": "اسٹال کے فرش کا رقبہ",
  "Interiors & fit-outs": "اندرونی آرائش اور تنصیب",
  "Floor area": "فرش کا رقبہ",
  "Matching rooms": "ایک جیسے کمرے",
  "Architectural models": "تعمیراتی ماڈل",
  "Model footprint": "ماڈل کی بنیاد کا رقبہ",
  "Actual width": "اصل چوڑائی",
  "Actual depth": "اصل گہرائی",
  "Scale 1 to": "پیمانہ ۱ بمقابلہ",
  "Sculptures & monuments": "مجسمے اور یادگاریں",
  "Base footprint": "بنیاد کا رقبہ",
  "Base width": "بنیاد کی چوڑائی",
  "Base depth": "بنیاد کی گہرائی",
  "Festive & Ramadan decor": "تہواروں اور رمضان کی سجاوٹ",
  "Decor pieces": "سجاوٹ کی اشیا",
  "Display areas": "نمائش کی جگہیں",
  "Pieces per area": "ہر جگہ اشیا کی تعداد",
  "Corporate gifts & awards": "کاروباری تحائف اور اعزازات",
  "Gift items": "تحائف کی تعداد",
  "Gift sets": "تحائف کے سیٹ",
  "Choose products for each set": "ہر سیٹ کی اشیا منتخب کریں",
  "Mug": "مگ",
  "Temperature display water bottle": "درجہ حرارت دکھانے والی پانی کی بوتل",
  "Diary": "ڈائری",
  "Pen": "قلم",
  "Keychain": "کی چین",
  "Cardholder": "کارڈ ہولڈر",
  "Rigid box": "مضبوط ڈبہ",
  "Design file (optional)": "ڈیزائن فائل (اختیاری)",
  "PDF, JPG or PNG up to 5 MB. Sent only with your request.": "پی ڈی ایف، جے پی جی یا پی این جی، زیادہ سے زیادہ ۵ ایم بی۔ فائل صرف درخواست کے ساتھ بھیجی جائے گی۔",
  "Choose a PDF, JPG or PNG up to 5 MB.": "۵ ایم بی تک کی پی ڈی ایف، جے پی جی یا پی این جی فائل منتخب کریں۔",
  "Remove file": "فائل ہٹائیں",
  "Each selection adds one item. Increase the count for extra pieces.": "ہر انتخاب سے ایک شے شامل ہوتی ہے۔ اضافی اشیا کے لیے تعداد بڑھائیں۔",
  "Items per set": "ہر سیٹ میں اشیا",
  "Products and logo": "مصنوعات اور لوگو",
  "Custom Box": "کسٹم ڈبہ",
  "Paan Box": "پان کا ڈبہ",
  "Art card and finish": "آرٹ کارڈ اور فنشنگ",
  "300 GSM · Four-colour print": "300 جی ایس ایم · چار رنگوں کی پرنٹنگ",
  "350 GSM · Four-colour print, lamination, spot UV and embossed logo": "350 جی ایس ایم · چار رنگوں کی پرنٹنگ، لیمینیشن، اسپاٹ یو وی اور ابھرا ہوا لوگو",
  "Boxes": "ڈبے",
  "Other quantities and sizes are quoted separately.": "دوسری تعداد اور سائز کی قیمت علیحدہ دی جائے گی۔",
  "Packaging design": "پیکیجنگ ڈیزائن",
  "Box surface area": "ڈبے کی سطح کا رقبہ",
  "Length": "لمبائی",
  "Six faces only. Allow extra stock for flaps, seams and waste.": "صرف چھ سطحوں کا رقبہ ہے۔ تہوں، جوڑوں اور کٹائی کے لیے اضافی مواد رکھیں۔",
  "Custom Calligraphy": "حسبِ فرمائش خطاطی",
  "Medals": "تمغے",
  "Total medals": "کل تمغے",
  "Albums": "البم",
  "Total spreads": "کل دو صفحاتی حصے",
  "Spreads per album": "فی البم دو صفحاتی حصے",
  "Page size and cover": "صفحے کا سائز اور سرورق",
  "Trophies": "ٹرافیاں",
  "Total trophies": "کل ٹرافیاں",
  "Lights": "لائٹس",
  "Light fittings": "لائٹ فٹنگز",
  "Zones": "حصے",
  "Lights per zone": "فی حصہ لائٹس",
  "Light type and wattage": "لائٹ کی قسم اور واٹ",
  "Flags": "جھنڈے",
  "Fabric area": "کپڑے کا رقبہ",
  "Pole": "ڈنڈا",
  "Flag only": "صرف جھنڈا",
  "Include pole": "ڈنڈے سمیت",
  " (Rs)": " (روپے)",
  "Your unit rate (Rs)": "فی عدد آپ کا ریٹ (روپے)",
  " (optional)": " (اختیاری)",
  "Fill in the required measurements or quantities to see your result. Use whole numbers for counts.": "نتیجہ دیکھنے کے لیے مطلوبہ پیمائش یا تعداد درج کریں۔ تعداد کے لیے پورے عدد لکھیں۔",
  " each": " فی عدد",
  "Stateart confirms the final price after reviewing your brief.": "تفصیلات کا جائزہ لے کر اسٹیٹ آرٹ حتمی قیمت بتائے گا۔",
  "Normal flex": "عام فلیکس",
  "Frontlit banners and outdoor boards": "بینر اور بیرونی بورڈ",
  "Product type": "مصنوعات کی قسم",
  "Standard": "عام",
  "15-inch brass shield with laser-printed logo and name": "15 انچ کی پیتل کی شیلڈ، لیزر پرنٹ شدہ لوگو اور نام",
  "Star flex": "اسٹار فلیکس",
  "Thicker, lasts longer outdoors": "زیادہ موٹا اور باہر دیرپا",
  "Backlit flex": "بیک لِٹ فلیکس",
  "For lit boxes, light shines through": "لائٹ باکس کے لیے، جس سے روشنی گزرے",
  "Vinyl sticker": "وائنل اسٹیکر",
  "Glass, walls and vehicles": "شیشے، دیواروں اور گاڑیوں کے لیے",
  "One-way vision": "ون وے وژن",
  "Shop glass, see out from inside": "دکان کے شیشے پر اندر سے باہر کا منظر",
  "Panaflex sign board": "پینا فلیکس سائن بورڈ",
  "Flex in a lit frame, with fitting": "روشن فریم میں فلیکس، فٹنگ سمیت",
  "Indoor fixed": "مستقل اندرونی اسکرین",
  "Malls, offices, shops": "مال، دفاتر اور دکانیں",
  "Outdoor fixed": "مستقل بیرونی اسکرین",
  "Billboards, shop fronts": "بل بورڈ اور دکانوں کے سامنے",
  "Rental / stage": "کرائے یا اسٹیج کے لیے",
  "Events, concerts, weddings": "تقریبات، کنسرٹ اور شادیاں"
};
function calcLabel(value) {
  return document.documentElement.lang === 'ur' && Object.hasOwn(calcLabels, value) ? calcLabels[value] : value;
}
// Each calculator describes the measurements needed for one quote.
function createServicePlanner(pricing, extraServices = []) {
  const byId = id => document.getElementById(id);
  const form = byId('projectFields');
  const printProducts = window.stateartPrintCatalog && window.createPrintProducts?.({form, onRefresh:update, pricing});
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
  for (const page of extraServices) {
    if (Object.hasOwn(catalog,page.id)) continue;
    const fields = page.media ? [
      text('goal','Campaign goal|Muhim ka maqsad'),
      option('channel','Preferred channel|Pasandeeda zariya',[
        'Decide later|Baad mein','Outdoor advertising and digital screens|Billboards aur digital screens',
        'Digital media|Digital media','Print media|Print media','Multiple channels|Mukhtalif zaraye',
        'Transit advertising|Gaari par ishtihar','Newspapers|Akhbarat','In-store or event|Dukan ya taqreeb'
      ]),
      text('audience','Target audience|Kin logon tak pohanchna hai'),
      text('city','Target cities|Matlooba shehar'),
      {...date,label:'Launch date|Muhim shuru karne ki tareekh'},
      option('duration','Campaign duration|Muhim ki muddat',[
        'Decide later|Baad mein','One day|Aik din','One week|Aik hafta','Two weeks|Do haftay',
        'One month|Aik mahina','Three months|Teen mahinay','Other duration|Doosri muddat'
      ]),
      ...(['media-planning','digital-outdoor-advertising','transit-advertising','advertising-agency'].includes(page.id) ? [
        option('compare','Outdoor comparison|Outdoor ka muqabla',[
          'No comparison needed|Muqabla zaroori nahin','Billboard and digital screen|Billboard aur screen',
          'Digital screen and transit|Screen aur gaari','Billboard and transit|Billboard aur gaari','All three formats|Teenon zaraye'
        ]),
        text('site','Route, site or landmark|Raasta ya jagah')
      ] : []),
      {name:'budget',label:'Budget in PKR|Budget rupay mein',type:'rate',optional:true}
    ] : [text('details','Project details|Kaam ki tafseel'),city,{...date,label:'Required by|Kab tak chahiye'}];
    catalog[page.id] = {name:page.name,page,fields};
  }
  const parent = {
    '3d-sign-boards':'signage', 'exhibition-stall-fabrication':'exhibition-stands',
    'billboard-advertising':'outdoor-advertising', 'vehicle-branding':'outdoor-advertising',
    'retail-branding':'branding'
  };
  const metres = {ft:0.3048, m:1, cm:0.01, in:0.0254};
  const languages = (text, lang) => {
    const [english, roman] = text.split('|');
    return lang === 'ur-PK' ? calcLabel(english) : lang === 'ur' && roman ? roman : english;
  };
  const format = value => value.toLocaleString('en-PK', value < 0.01
    ? {maximumSignificantDigits:4} : {maximumFractionDigits:2});
  const drafts = new Map();
  let selected, unit, language, summary;
  const label = text => languages(text, language);
  const titleFor = spec => spec.page ? (language === 'ur-PK' ? spec.page.ur : spec.name) : label(spec.name);
  const giftProducts = [
    'Mug|Mug', 'Temperature display water bottle|Temperature dikhane wali pani ki bottle',
    'Diary|Diary', 'Pen|Pen', 'Keychain|Keychain', 'Cardholder|Cardholder', 'Rigid box|Rigid box'
  ];
  const gifts = new Set();
  // No name on the artwork control. A file must never enter pricing data, drafts or shares.
  const artwork = document.createElement('input');
  artwork.type = 'file';
  artwork.accept = '.pdf,.png,.jpg,.jpeg';
  artwork.id = 'giftDesign';
  function renderGiftPicker() {
    const group = document.createElement('fieldset');
    group.className = 'full gift-choices';
    const title = document.createElement('legend');
    title.textContent = label('Choose products for each set|Har set ki cheezain chunein');
    const hint = document.createElement('small');
    hint.textContent = label('Each selection adds one item. Increase the count for extra pieces.|Har intikhab se aik cheez shamil hoti hai. Mazeed cheezon ke liye tadaad barhayein.');
    const grid = document.createElement('div');
    group.append(title,hint,grid);
    const count = form.elements.namedItem('items');
    count.min = Math.max(1,gifts.size);
    for (const product of giftProducts) {
      const wrap = document.createElement('label');
      const box = document.createElement('input');
      box.type = 'checkbox';
      box.checked = gifts.has(product);
      box.oninput = () => {
        const extra = Math.max(0,(count.valueAsNumber || 0) - Math.max(1,gifts.size));
        if (box.checked) gifts.add(product);
        else gifts.delete(product);
        count.min = Math.max(1,gifts.size);
        count.value = Number(count.min) + extra;
      };
      wrap.append(box,document.createTextNode(label(product)));
      grid.append(wrap);
    }
    form.prepend(group);
    const file = document.createElement('div');
    file.className = 'full gift-art';
    const caption = document.createElement('label');
    caption.htmlFor = artwork.id;
    caption.textContent = label('Design file (optional)|Design file (ikhtiyari)');
    const help = document.createElement('small');
    help.id = 'giftDesignHelp';
    artwork.setAttribute('aria-describedby',help.id);
    const remove = document.createElement('button');
    remove.type = 'button';
    remove.textContent = label('Remove file|File hatayein');
    remove.onclick = () => {
      artwork.value = '';
      artwork.dispatchEvent(new Event('input',{bubbles:true}));
      artwork.focus();
    };
    const upload = document.createElement('div');
    upload.className = 'gift-upload';
    const titleButton = document.createElement('span');
    titleButton.textContent = 'فائل منتخب کریں';
    const filename = document.createElement('bdi');
    filename.setAttribute('aria-live','polite');
    artwork.oninput = () => {
      const item = artwork.files[0];
      filename.textContent = item?.name || 'کوئی فائل منتخب نہیں کی گئی';
      const invalid = item && (!/\.(pdf|png|jpe?g)$/i.test(item.name) || !item.size || item.size>5*1024*1024);
      const message = invalid ? label('Choose a PDF, JPG or PNG up to 5 MB.|5 MB tak ki PDF, JPG ya PNG chunein.') : '';
      artwork.setCustomValidity(message);
      artwork.setAttribute('aria-invalid',String(Boolean(invalid)));
      help.textContent = message || label('PDF, JPG or PNG up to 5 MB. Sent only with your request.|5 MB tak PDF, JPG ya PNG. Sirf darkhwast ke saath bheji jaye gi.');
      remove.hidden = !item;
    };
    artwork.oninput();
    if(language === 'ur-PK'){
      upload.append(artwork,titleButton,filename);
      file.append(caption,upload,help,remove);
    }else file.append(caption,artwork,help,remove);
    form.append(file);
  }

  function render(slug, lang) {
    language = lang;
    const spec = catalog[slug];
    picker.replaceChildren();
    for (const [key, item] of Object.entries(catalog)) {
      picker.add(new Option(titleFor(item), key));
    }
    picker.value = slug;
    if (slug !== 'printing') printProducts?.leave();
    if (!spec.calculate && !spec.page) return;
    selected = slug;
    const saved = drafts.get(slug) || {};
    unit = saved.unit || spec.unit;
    form.classList.remove('paan-box');
    form.replaceChildren();
    byId('projectTitle').textContent = titleFor(spec);
    byId('measure').hidden = !spec.unit;
    if (spec.unit) byId('unit').value = unit;
    const fields = spec.fields.filter(field=>field.name!=='material');
    for (const field of fields) {
      const wrap = document.createElement('label');
      wrap.className = field.type === 'text' || field.type === 'rate' ? 'f full' : 'f';
      const caption = document.createElement('span');
      let title = label(field.label);
      if (field.type === 'size') title += ' (' + calcLabel(unit) + ')';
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
    if (slug === 'corporate-gifts') renderGiftPicker();
    if (slug === 'printing') printProducts?.render(lang);
    update();
  }

  function boxFields(active) {
    form.classList.toggle('paan-box',active);
    byId('measure').hidden = active;
    for (const name of ['length','width','height','qty']) {
      const field = form.elements.namedItem(name);
      field.disabled = active;
      field.closest('label').hidden = active;
    }
    if (!form.elements.namedItem('boxStock')) {
      const saved = drafts.get('packaging') || {};
      for (const [name,title,choices] of [
        ['boxStock','Art card and finish',[[300,'300 GSM · Four-colour print'],[350,'350 GSM · Four-colour print, lamination, spot UV and embossed logo']]],
        ['boxQty','Quantity',[[1000,'1,000'],[5000,'5,000']]]
      ]) {
        const wrap = document.createElement('label');
        wrap.className = 'f full';
        const caption = document.createElement('span');
        caption.textContent = calcLabel(title);
        const select = document.createElement('select');
        select.name = name;
        for (const [id,text] of choices) select.add(new Option(calcLabel(text),String(id)));
        if (saved[name]) select.value = saved[name];
        wrap.append(caption,select);
        form.append(wrap);
      }
    }
    for (const name of ['boxStock','boxQty']) {
      const field = form.elements.namedItem(name);
      field.disabled = !active;
      field.closest('label').hidden = !active;
    }
  }

  function update() {
    if (printProducts?.active()) return printProducts.update();
    const spec = catalog[selected];
    // Keep the selection stable across rate refreshes and language changes.
    const variants = pricing.variants?.(selected) || {};
    if (selected === 'trophies') variants['brass-15'] = calcLabel('15-inch brass shield with laser-printed logo and name');
    if (selected === 'packaging') variants.paan = calcLabel('Paan Box');
    let variant = form.elements.namedItem('rateType');
    if (Object.keys(variants).length || variant) {
      if (!variant) {
        const wrap = document.createElement('label');
        wrap.className = 'f full';
        const caption = document.createElement('span');
        caption.textContent = calcLabel(selected === 'packaging' ? 'Custom Box' : 'Product type');
        variant = document.createElement('select');
        variant.name = 'rateType';
        wrap.append(caption,variant);
        form.prepend(wrap);
      }
      const previous = variant.value || drafts.get(selected)?.rateType || '';
      const signature = JSON.stringify(variants);
      if (variant.dataset.options !== signature) {
        variant.dataset.options = signature;
        variant.replaceChildren(new Option(calcLabel('Standard'),''));
        for (const [id,name] of Object.entries(variants)) variant.add(new Option(name,id));
        if (previous && !Object.hasOwn(variants,previous)) variant.add(new Option(calcLabel('Price on request'),previous));
        variant.value = previous;
      }
    }
    const paan = selected === 'packaging' && variant.value === 'paan';
    if (selected === 'packaging') boxFields(paan);
    const values = Object.fromEntries(new FormData(form));
    drafts.set(selected,{...(selected === 'packaging' ? drafts.get(selected) : {}),...values,unit,original:drafts.get(selected)?.original || {}});
    const result = byId('projectResult');
    const details = byId('breakdown');
    const cost = byId('estimateCost');
    const prompt = byId('plannerHint');
    const imperial = unit === 'ft' || unit === 'in';
    const billingUnit = spec.unit ? (imperial ? 'sq ft' : 'm²') : 'unit';
    const valid = Array.from(form.elements).every(input => input.disabled || input.validity.valid);
    summary = '';
    result.hidden = !valid;
    prompt.hidden = valid;
    byId('share').disabled = !valid;
    if (!valid) {
      prompt.textContent = spec.page ? label('Enter a budget greater than zero or leave it blank.|Budget zero se zyada likhein ya khaali chhorein.') : label('Fill in the required measurements or quantities to see your result. Use whole numbers for counts.|Nateeja dekhne ke liye size ya tadaad likhein. Tadaad poore adad mein likhein.');
      return;
    }
    const numbers = {};
    const summaryLabel = text => languages(text,language==='ur-PK'?'ur-PK':'en');
    const lines = [spec.page ? titleFor(spec) : summaryLabel(spec.name)];
    if (selected === 'corporate-gifts' && gifts.size) {
      lines.push(calcLabel('Products per set')+': ' + giftProducts.filter(p=>gifts.has(p)).map(p=>summaryLabel(p)).join(', '));
    }
    if (values.rateType) lines.push(calcLabel('Product type') + ': ' + variant.selectedOptions[0].text);
    for (const field of spec.fields) {
      let value = values[field.name];
      if (!value) continue;
      if (field.choices) value = summaryLabel(field.choices[value]);
      if (field.type === 'size' || field.type === 'count') numbers[field.name] = Number(value);
      lines.push(summaryLabel(field.label) + ': ' + value + (field.type === 'size' ? ' ' + calcLabel(unit) : ''));
    }
    if (spec.page) {
      byId('resultLabel').textContent = label('Pricing|Qeemat');
      byId('totalValue').textContent = label('On request|Darkhwast par');
      const compareTip = [
        '', 'Compare the rental period with the number of screen plays.',
        'Compare screen hours with vehicle routes and stops.',
        'Compare a fixed site with the areas a vehicle covers.',
        'Compare site rent, screen slots and approved vehicle space.'
      ][Number(values.compare)] || '';
      details.textContent = [values.city, compareTip && label(compareTip)].filter(Boolean).join(' · ');
      cost.hidden = true;
      cost.textContent = '';
      byId('projectRateHint').hidden = true;
      byId('resultNote').textContent = label('Send your requirements for a custom quotation.|Quote ke liye apni zarooriyat bhejein.');
      summary = lines.join('\n');
      return;
    }
    if (paan) {
      const count = Number(values.boxQty);
      const finish = form.elements.namedItem('boxStock').selectedOptions[0].text;
      const price = pricing.measured(selected,'unit',count,count,undefined,values);
      byId('resultLabel').textContent = calcLabel('Boxes');
      byId('totalValue').textContent = format(count);
      details.textContent = finish;
      cost.hidden = false;
      cost.textContent = price?.display || calcLabel('Price on request');
      byId('resultNote').textContent = calcLabel('Other quantities and sizes are quoted separately.');
      lines.push(finish,calcLabel('Boxes') + ': ' + format(count),price?.summary || '');
      summary = lines.join('\n');
      return;
    }
    const total = spec.calculate(numbers);
    const areaM = spec.unit ? total * metres[unit] ** 2 : null;
    const areaFt = areaM / metres.ft ** 2;
    const billingQuantity = spec.unit ? (imperial ? areaFt : areaM) : total;
    let main = format(total);
    const extra = [];
    if (spec.unit) {
      main = format(billingQuantity) + ' ' + calcLabel(billingUnit);
      extra.push(imperial ? format(areaM) + ' ' + calcLabel('m²') : format(areaFt) + ' ' + calcLabel('sq ft'));
      if (numbers.qty > 1) extra.push(format(billingQuantity/numbers.qty) + ' ' + calcLabel(billingUnit) + label(' each| fi piece'));
      if (numbers.scale) {
        const cm = metres[unit] * 100 / numbers.scale;
        extra.push(calcNumber(format(numbers.width * cm) + ' × ' + format(numbers.depth * cm)) + ' ' + calcLabel('cm'));
      }
    } else {
      extra.push(calcNumber(spec.fields.filter(field => field.type === 'count').map(field => numbers[field.name]).join(' × ')));
    }
    byId('resultLabel').textContent = label(spec.result);
    byId('totalValue').textContent = main;
    details.textContent = extra.join(' · ');
    lines.push(summaryLabel(spec.result) + ': ' + main + ' (' + extra.join(', ') + ')');
    const price = pricing.measured(selected,billingUnit,billingQuantity,numbers.qty||1,undefined,values);
    cost.hidden = !price;
    if(price){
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
    const convert = (key, factor) => {
      if (!saved[key]) return;
      const original = saved.original[key] ??= {unit, value:saved[key]};
      saved[key] = original.unit === next ? original.value :
        String(Number((original.value * factor(original.unit)).toPrecision(8)));
    };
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
      if (printProducts?.active()) return printProducts.brief();
      if (!form.reportValidity() || !summary) return null;
      if (catalog[selected].page) return {type:'service:'+selected,summary};
      const design = selected === 'corporate-gifts' ? artwork.files[0] : undefined;
      return {type:languages(catalog[parent[selected] || selected].name,'en'),summary,design};
    }
  };
}
