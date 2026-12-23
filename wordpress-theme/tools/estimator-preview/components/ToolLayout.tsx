import type {ReactNode} from 'react';
import {Phone, Share2} from 'lucide-react';
import InstallTool from './InstallTool';

type Props={children:ReactNode;calculator?:boolean;urdu?:boolean};

export function ToolHeader({children,calculator,urdu}:Props){
  const home=urdu?'/urdu/':'/';
  return <header className="tool-header sa-head">
    <div className="sa-wrap">
      <a className="sa-logo" href={home} target="_top" aria-label={urdu?'اسٹیٹ آرٹ ہوم':'Stateart home'}>
        <img alt="Stateart" width="146" height="29" src={calculator?'wordmark.svg':'/estimator-preview/wordmark.svg'}/>
      </a>
      <nav aria-label={urdu?'ٹولز':'Tools'}>
        <a href={home+'services/'} target="_top"><span>{urdu?'خدمات':'Services'}</span></a>
        {children}
      </nav>
      <a className="sa-home back-home" href={home} target="_top">
        <span>{urdu?'ویب سائٹ پر واپس جائیں':'Back to website'}</span><span className="sa-arrow" aria-hidden="true">{urdu?'←':'→'}</span>
      </a>
    </div>
  </header>
}

export function ToolIntro({children,calculator,urdu}:Props){
  return <div className="tool-intro sa-intro">
    <div>{children}</div>
    <InstallTool calculator={calculator} urdu={urdu}/>
  </div>
}

export function QuoteLink({children,href,id,urdu}:{children:ReactNode;href:string;id?:string;urdu?:boolean}){
  return <a className="tool-quote" href={href} id={id}>
    <span>{children}</span><span className="arrow-circle" aria-hidden="true">{urdu?'←':'→'}</span>
  </a>
}

type FooterProps={
  copy?:Record<string,string>;
  urdu?:boolean;
  order?:string;
  onShare?:()=>void;
  disabled?:boolean;
};

export function ToolFooter({copy,urdu=false,order,onShare,disabled=false}:FooterProps){
  const href=copy ? (urdu?'/urdu/contact/':'/contact/') : order;
  return <>
    <footer className="tool-footer sa-wrap" dir={urdu?'rtl':'ltr'}>
      <a href={urdu?'/urdu/privacy-policy/':'/privacy-policy/'} target="_blank" rel="noopener">
        {urdu?'رازداری کی پالیسی':'Privacy policy'}
      </a> · <span data-t="foot">{copy?.foot??'Made by Stateart, Lahore. Printing, signage and advertising since 2006.'}</span>
      {' · '}<a href={urdu?'/urdu/':'/'} target="_top" dir="ltr">stateart.pk</a>
    </footer>
    <nav className="tool-actions" aria-label={urdu?'اسٹیٹ آرٹ سے رابطہ':'Contact Stateart'}>
      <div>
        <a className="tool-action" href="tel:+923117778601">
          <Phone size={17} aria-hidden="true"/><span data-t="call">{copy?.call??'Call'}</span>
        </a>
        <button className="tool-action" type="button" id="share" onClick={onShare} disabled={disabled}>
          <Share2 size={17} aria-hidden="true"/><span data-t="share">{copy?.share??'Share'}</span>
        </button>
        {href ? <QuoteLink id="quote" href={href} urdu={urdu}>
          <span data-t="quote">{copy?.quote??'Request order'}</span>
        </QuoteLink> : <button type="button" className="tool-action" disabled>Request order</button>}
      </div>
    </nav>
  </>;
}
