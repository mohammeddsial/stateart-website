(() => {
 const urQuote=document.documentElement.lang==='ur';
 const form=document.querySelector('#brief-form'), dialog=form?.closest('dialog');
 if(!dialog)return;
 const field=form.querySelector('[name="message"]');
 const emailField=form.querySelector('[name="email"]');
 const options=form.querySelector('.chips');
 if(!field||!options||!emailField)return;
 let last='';
 const giftType='Corporate gifts & awards';
 let designInput, designHint, designClear,designService;
 function prepareDesign(service,file,expected){
  designService=service;
  if(designInput){
   designInput.value='';
   designInput.disabled=false;
   designInput.closest('label').hidden=false;
  }
  showDesign(file,expected||!!file);
 }
 function showDesign(file,expected=false){
  const artwork=designService!==giftType;
  if(!designInput){
   const label=document.createElement('label');
   const title=document.createElement('span');
   title.className='field-label';
   title.textContent=urQuote?'ڈیزائن فائل (اختیاری)':'Design file (optional)';
   designInput=document.createElement('input');
   designInput.type='file';
   designInput.setAttribute('aria-describedby','gift-file-hint');
   designHint=document.createElement('span');
   designHint.id='gift-file-hint';
   designHint.className='field-hint';
   designHint.setAttribute('role','status');
   designClear=document.createElement('button');
   designClear.type='button';
   designClear.className='u';
   designClear.onclick=()=>{designInput.value='';showDesign();designInput.focus()};
   designInput.onchange=()=>showDesign();
   label.append(title,designInput,designHint);
   field.closest('label').after(label,designClear);
   function updateService(){
    if(!designInput)return;
    const active=[...options.querySelectorAll('input:checked')].some(el=>el.value===designService);
    designInput.disabled=!active;
    if(!active){designInput.value='';showDesign()}
    designInput.closest('label').hidden=!active;
   }
   options.addEventListener('change',updateService);
   form.addEventListener('reset',()=>{
    options.removeEventListener('change',updateService);
    label.remove();designClear.remove();designInput=null;
   },{once:true});
  }
  designInput.name=artwork?'quote-design':'gift-design';
  designInput.accept=artwork?'.jpg,.jpeg,.png,.webp':'.pdf,.jpg,.jpeg,.png';
  if(file && !designInput.files.length){
   try{
    const transfer=new DataTransfer();
    transfer.items.add(file);
    designInput.files=transfer.files;
   }catch{} // Older mobile browsers can reselect the original below.
  }
  const item=designInput.files[0];
  const missing=expected&&!item;
  const invalid=item&&(!item.size || (artwork
   ? (!/\.(webp|png|jpe?g)$/i.test(item.name)||item.size>10485760)
   : (!/\.(pdf|png|jpe?g)$/i.test(item.name)||item.size>5242880)));
  const imageHint=urQuote?'جے پی جی، پی این جی یا ویب پی، زیادہ سے زیادہ ۱۰ ایم بی۔':'JPG, PNG or WebP up to 10 MB.';
  const error=missing?(urQuote?'فائل دوبارہ منتخب کریں یا فائل کے بغیر جاری رکھیں۔':'Reselect the design file or continue without it.'):
   invalid?(artwork?imageHint:(urQuote?'۵ ایم بی تک پی ڈی ایف، جے پی جی یا پی این جی منتخب کریں۔':'Choose a PDF, JPG or PNG up to 5 MB.')):'';
  designInput.setCustomValidity(error);
  designHint.textContent=error||(artwork?(item?(urQuote?'یہ ڈیزائن درخواست کے ساتھ اسٹیٹ آرٹ کو بھیجا جائے گا۔':'This design will be sent to Stateart with your request.'):imageHint):(urQuote?'پی ڈی ایف، جے پی جی یا پی این جی، زیادہ سے زیادہ ۵ ایم بی۔':'PDF, JPG or PNG up to 5 MB.'));
  designClear.hidden=!item&&!missing;
  designClear.textContent=missing?(urQuote?'فائل کے بغیر جاری رکھیں':'Continue without file'):(urQuote?'فائل ہٹائیں':'Remove file');
 }
 form.addEventListener('submit',event=>{
  if(designInput&&!designInput.reportValidity()){
   event.preventDefault();
   event.stopImmediatePropagation();
  }
 },true);
 function fillEmail(email){
  if(typeof email!=='string'||email.length>254||!/^[^\s@]+@[^\s@]+\.[a-z]{2,}$/i.test(email))return;
  emailField.value=email;
  emailField.dispatchEvent(new Event('input',{bubbles:true}));
 }
 function receiveEmail(ref,origin){
  if(!/^[a-f0-9]{32}$/.test(ref))return;
  if(!origin){
   try{
    const item=JSON.parse(sessionStorage.getItem('sa-quote-email'));
    if(item?.ref!==ref)return;
    sessionStorage.removeItem('sa-quote-email');
    if(item.expires>Date.now())fillEmail(item.email);
   }catch{}
   return;
  }
  const opener=window.opener;
  if(!opener || (origin!==location.origin && (location.origin!=='https://stateart.pk'||
     !/^https:\/\/stateart-website(?:-[a-z0-9-]+-zahidshersial)?\.vercel\.app$/.test(origin))))return;
  function stop(){
   window.removeEventListener('message',receive);
   emailField.removeEventListener('input',stop);
   form.removeEventListener('reset',stop);
   clearTimeout(timeout);
  }
  function receive(event){
   if(event.origin!==origin||event.source!==opener||
      event.data?.type!=='sa-quote-email'||event.data.ref!==ref)return;
   stop();
   fillEmail(event.data.email);
   if(designInput && !designInput.disabled && event.data.design instanceof File)showDesign(event.data.design,true);
  }
  const timeout=setTimeout(stop,60000);
  window.addEventListener('message',receive);
  emailField.addEventListener('input',stop);
  form.addEventListener('reset',stop);
  opener.postMessage({type:'sa-quote-ready',ref},origin);
 }
 const phone=form.querySelector('[name="phone"]');
 let chatRequest;
 function clearContact(){
  chatRequest?.abort();
  if(phone?.readOnly && form.querySelector('[name="sa_wa_phone_ref"]')){
   phone.readOnly=false;
   phone.value='';
  }
  form.querySelector('[data-wa-contact]')?.remove();
  form.querySelector('[data-wa-receipt]')?.remove();
 }
 form.addEventListener('reset',clearContact);
 form.addEventListener('wa-expired',()=>{
  clearContact();
  phone?.focus();
 });
 async function selectContact(ref){
  if(!phone || new URL(form.action).origin!==location.origin)return;
  const controller=chatRequest=new AbortController();
  const {signal}=controller;
  try{
   const res=await fetch('/wp-json/stateart/v1/quote-chat',{
    method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({ref}),
    cache:'no-store',credentials:'omit',referrerPolicy:'no-referrer',signal
   });
   if(!res.ok)throw new Error();
   const {last4}=await res.json();
   if(!/^\d{4}$/.test(last4))throw new Error();
   if(signal.aborted || phone.value.trim())return;
   const contact=document.createElement('div');
   contact.dataset.waContact='1';
   const link=document.createElement('input');
   link.type='hidden';
   link.name='sa_wa_phone_ref';
   link.value=ref;
   const edit=document.createElement('button');
   edit.type='button';
   edit.className='field-hint u';
   edit.textContent=urQuote?'دوسرا نمبر استعمال کریں':'Use a different number';
   edit.addEventListener('click',()=>{
    contact.remove();
    const receipt=form.querySelector('[name="sa_wa_ref"]');
    if(receipt)receipt.checked=false;
    phone.readOnly=false;
    phone.value='';
    phone.focus();
   });
   contact.append(link,edit);
   phone.closest('.f-row').after(contact);
   phone.readOnly=true;
   phone.value='WhatsApp •••• '+last4;
   phone.dispatchEvent(new Event('input',{bubbles:true}));
  }catch{
   if(signal.aborted)return;
   const hint=form.querySelector('[data-wa-receipt]');
   if(hint)hint.textContent=urQuote?'واٹس ایپ لنک دستیاب نہیں۔ اپنا فون نمبر لکھیں یا نیا لنک حاصل کریں۔':'WhatsApp link unavailable. Enter your phone number or request a new link.';
  }
 }
 function openQuote(type,description,waRef,email,design,expected=false){
  if (!description) return;
  const special = ['Flex','SMD'].includes(type);
  const service = Array.from(options.querySelectorAll('input[name=service]'))
    .find(input => input.value === type && !input.closest('[data-calc-quote]'));
  const page = JSON.parse(document.getElementById('sa-service-pages')?.textContent || '[]')
    .find(item => 'service:'+item.id === type);
  if (!special && !service && !page) return;
  const label=(page?.name || type)+' quote';
  const heading=urQuote && page?.ur ? page.ur+' کے لیے قیمت کی درخواست' : label+' request';
  const summary=heading+'\n'+description.slice(0,700);
  const previous=field.value.startsWith(last)?field.value.slice(last.length):field.value;
  field.value=summary+'\n\n'+previous.trimStart();
  last=summary;
  field.dispatchEvent(new Event('input',{bubbles:true}));
  let box = service;
  if (special || page) {
    let chip = options.querySelector('[data-calc-quote]');
    if (!chip) {
      chip = document.createElement('label');
      chip.dataset.calcQuote = '1';
      chip.innerHTML = '<input type="checkbox" name="service"><span></span>';
      options.prepend(chip);
      form.addEventListener('reset', () => { chip.remove(); last = ''; }, {once:true});
    }
    chip.querySelector('span').textContent = page ? (urQuote ? page.ur : page.name) : urQuote ? (type==='Flex'?'فلیکس کا تخمینہ':'ایس ایم ڈی کا تخمینہ') : label;
    box = chip.querySelector('input');
    box.value = page?.name || label;
  }
  box.checked = true;
  box.dispatchEvent(new Event('change',{bubbles:true}));
  if(type===giftType||special)prepareDesign(special?label:giftType,design,expected);
  else if(designInput){
   designInput.value='';
   designInput.disabled=true;
   designInput.closest('label').hidden=true;
   designClear.hidden=true;
  }
  clearContact();
  if (/^[a-f0-9]{32}$/.test(waRef)) {
    const receipt = document.createElement('label');
    receipt.dataset.waReceipt = '1';
    receipt.className = 'field-hint';
    const optIn = document.createElement('input');
    optIn.type = 'checkbox';
    optIn.name = 'sa_wa_ref';
    optIn.value = waRef;
    optIn.checked = true;
    receipt.append(optIn, urQuote?' اسی واٹس ایپ چیٹ پر رسید بھیجیں۔ رسید نہیں چاہیے تو نشان ہٹا دیں۔':' Send a receipt to the original WhatsApp chat. Uncheck to skip.');
    form.querySelector('fieldset').after(receipt);
    selectContact(waRef);
  }
  dialog.classList.add('full');
  if(!dialog.open)dialog.showModal();
  dialog.scrollTop=0;
  fillEmail(email);
  emailField.focus({preventScroll:true});
  return true;
 }
 const frame=document.querySelector('#estimate iframe');
 if(frame){
  document.addEventListener('click',e=>{
   if(!e.target.closest('.service-intro a[href="#contact"],#contact .cta-btn')||e.ctrlKey||e.metaKey)return;
   if(typeof frame.contentWindow?.requestStateartQuote!=='function')return;
   e.preventDefault();e.stopImmediatePropagation();
   frame.contentWindow.requestStateartQuote();
  },true);
  window.stateartQuote=openQuote;
 }
 if(location.hash.startsWith('#calc-quote=')){
  const data=new URLSearchParams(location.hash.slice(1));
  history.replaceState(null,'',location.pathname+location.search);
  if(openQuote(data.get('calc-quote'),data.get('summary'),data.get('wa'),null,null,data.get('design')==='1')){
   receiveEmail(data.get('emailRef'),data.get('from'));
  }
 }
})();
