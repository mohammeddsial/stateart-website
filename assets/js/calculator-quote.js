(() => {
 const form=document.querySelector('#brief-form'), dialog=form?.closest('dialog');
 if(!dialog)return;
 const field=form.querySelector('[name="message"]');
 const options=form.querySelector('.chips');
 if(!field||!options)return;
 let last='';
 function openQuote(type,description,waRef){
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
  form.querySelector('[name="email"]').focus({preventScroll:true});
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
  openQuote(data.get('calc-quote'),data.get('summary'),data.get('wa'));
 }
})();
