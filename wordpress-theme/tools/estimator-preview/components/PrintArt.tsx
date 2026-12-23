// Original miniature print samples, drawn in the Stateart ink palette.
export default function PrintArt({id}:{id:string}){
const ink='#18295d',cyan='#00afe8',pink='#eb0088',yellow='#ffe348';
return <svg className="art" viewBox="0 0 108 76" aria-hidden="true">
<ellipse cx="54" cy="65" rx="35" ry="5" fill={ink} opacity=".08"/>
{id==='cards'?<g transform="translate(13 13) skewY(-9)">
{[10,8,6,4,2,0].map(y=><rect key={y} x="7" y={12+y} width="68" height="37" rx="2" fill={y?'#fefefe':ink} stroke="#bfcbde"/>)}
<path d="M8 48 31 13H8Z" fill={cyan}/><path d="M8 48 51 13H31Z" fill={pink}/>
<path d="M46 37H68M55 41H68" stroke="white" strokeWidth="2"/></g>:
id==='banners'?<g><path d="M30 64L75 68M54 61V69" stroke="#7f8ca2" strokeWidth="3"/>
<path d="M31 7L77 12V64L31 59Z" fill={ink}/><path d="M31 7 77 12 77 45 31 53Z" fill={cyan}/>
<circle cx="50" cy="29" r="15" fill={yellow}/><path d="M31 40 77 23V44L31 55Z" fill={pink}/>
<path d="M29 6 79 11M29 59 79 64" stroke="#b8c5d2" strokeWidth="3"/></g>:
id==='packaging'?<g><path fill="#ffc45c" d="M22 21 51 8 84 19 56 34Z"/><path fill="#c67836" d="M56 34 84 19V52L56 68Z"/><path fill="#ec9e46" d="M22 21 56 34V68L22 54Z"/><path d="M37 15 47 11 78 22 69 27V39L37 27Z" fill={ink}/><path d="M30 47 38 35 46 53" fill="none" stroke="white" strokeWidth="3"/></g>:
id==='design'?<g transform="rotate(-14 52 38)">{[ink,cyan,pink,yellow].map((c,i)=><g key={i} transform={'rotate('+(i*25-25)+' 45 57)'}><rect x="35" y="7" width="21" height="58" rx="3" fill="white" stroke="#bfcbde"/><rect x="37" y="9" width="17" height="34" fill={c}/></g>)}<circle cx="45" cy="57" r="3" fill={ink}/></g>:
<g><rect x="24" y="9" width="45" height="54" transform="rotate(-14 47 36)" fill={pink}/><rect x="31" y="9" width="45" height="55" fill={yellow}/><g transform="rotate(11 58 37)"><rect x="36" y="7" width="45" height="57" fill={ink}/><path d="M36 7H81V27L36 47Z" fill={cyan}/><circle cx="59" cy="26" r="13" fill={pink}/><path d="M36 39 64 22 81 40Z" fill={yellow}/><path d="M43 49H72M43 54H63" stroke="white" strokeWidth="2.2"/></g></g>}
</svg>}
