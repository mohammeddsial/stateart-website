const id=s=>document.getElementById(s),rows=[...document.querySelectorAll('tbody tr')],form=id('filters'),selects=[...form.querySelectorAll('select')],csv=JSON.parse(id('records').textContent);
const norm=s=>s.toLowerCase().replace(/[\s\W_]+/g,' ').trim();
const strings=csv.slice(1).map(r=>norm(r.join(' ')));
function apply(){
 const words=norm(id('q').value).split(' ').filter(Boolean);let n=0;
 rows.forEach((r,i)=>{r.hidden=!selects.every(s=>!s.value||r.dataset[s.id].split(' ').includes(s.value))||!words.every(word=>strings[i].includes(word));if(!r.hidden)n++});
 id('count').textContent=n+' of '+rows.length+' entries';id('empty').hidden=n>0;id('download').disabled=!n;
}
function readFilters(){const qp=new URLSearchParams(location.search);for(const s of selects)s.value=qp.get(s.id)||'';id('q').value=qp.get('q')||'';apply()}
form.addEventListener('submit',e=>e.preventDefault());form.addEventListener('input',apply);form.addEventListener('reset',()=>setTimeout(apply));readFilters();
id('download').onclick=()=>{const selected=[csv[0],...csv.slice(1).filter((r,i)=>!rows[i].hidden)];const raw=selected.map(r=>r.map(x=>'"'+String(x).replace(/"/g,'""')+'"').join(',')).join('\r\n');const url=URL.createObjectURL(new Blob(['\ufeff',raw],{type:'text/csv;charset=utf-8'}));const a=document.createElement('a');a.href=url;a.download='Stateart-'+(rows.length===62?'competitors':'rankings')+'-'+(selected.length-1)+'.csv';a.click();setTimeout(()=>URL.revokeObjectURL(url),1000)};