(() => {
 const form=document.querySelector('#brief-form'), dialog=form?.closest('dialog');
 if(!dialog)return;
 const field=form.querySelector('[name="message"]');
 const emailField=form.querySelector('[name="email"]');
 const options=form.querySelector('.chips');
 if(!field||!options||!emailField)return;
 let last='';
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
  if(!opener||location.origin!=='https://stateart.pk'||
     !/^https:\/\/stateart-website(?:-[a-z0-9-]+-zahidshersial)?\.vercel\.app$/.test(origin))return;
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
  }
  const timeout=setTimeout(stop,60000);
  window.addEventListener('message',receive);
  emailField.addEventListener('input',stop);
  form.addEventListener('reset',stop);
  opener.postMessage({type:'sa-quote-ready',ref},origin);
 }
 function openQuote(type,description,waRef,email){
  if (!description) return;
  const special = ['Flex','SMD'].includes(type);
  const service = Array.from(options.querySelectorAll('input[name=service]'))
    .find(input => input.value === type && !input.closest('[data-calc-quote]'));
  if (!special && !service) return;
  const label=type+' quote';
  const summary=label+' request\n'+description.slice(0,700);
  const previous=field.value.startsWith(last)?field.value.slice(last.length):field.value;
  field.value=summary+'\n\n'+previous.trimStart();
  last=summary;
  field.dispatchEvent(new Event('input',{bubbles:true}));
  let box = service;
  if (special) {
    let chip = options.querySelector('[data-calc-quote]');
    if (!chip) {
      chip = document.createElement('label');
      chip.dataset.calcQuote = '1';
      chip.innerHTML = '<input type="checkbox" name="service"><span></span>';
      options.prepend(chip);
      form.addEventListener('reset', () => { chip.remove(); last = ''; }, {once:true});
    }
    chip.querySelector('span').textContent = label;
    box = chip.querySelector('input');
    box.value = label;
  }
  box.checked = true;
  box.dispatchEvent(new Event('change',{bubbles:true}));
  form.querySelector('[data-wa-receipt]')?.remove();
  if (/^[a-f0-9]{32}$/.test(waRef)) {
    const receipt = document.createElement('label');
    receipt.dataset.waReceipt = '1';
    receipt.className = 'field-hint';
    const optIn = document.createElement('input');
    optIn.type = 'checkbox';
    optIn.name = 'sa_wa_ref';
    optIn.value = waRef;
    optIn.checked = true;
    receipt.append(optIn, ' Send a receipt to the original WhatsApp chat. Uncheck to skip.');
    form.querySelector('fieldset').after(receipt);
    form.addEventListener('reset', () => receipt.remove(), {once:true});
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
  if(openQuote(data.get('calc-quote'),data.get('summary'),data.get('wa'))){
   receiveEmail(data.get('emailRef'),data.get('from'));
  }
 }
})();
