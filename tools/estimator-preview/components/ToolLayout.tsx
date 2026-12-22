import type {ReactNode} from 'react';
import InstallTool from './InstallTool';

type Props={children:ReactNode;calculator?:boolean;urdu?:boolean};

export function ToolHeader({children,calculator,urdu}:Props){
  const home=urdu?'/urdu/':'/';
  return <header className="tool-header">
    <div className="tool-width">
      <a href={home} target="_top" aria-label={urdu?'اسٹیٹ آرٹ ہوم':'Stateart home'}>
        <img alt="Stateart" width="146" height="29" src={calculator?'wordmark.svg':'/estimator-preview/wordmark.svg'}/>
      </a>
      <a className="back-home" href={home} target="_top">
        <span aria-hidden="true">{urdu?'→':'←'}</span>{urdu?'ویب سائٹ پر واپس جائیں':'Back to website'}
      </a>
      <nav aria-label={urdu?'ٹولز':'Tools'}>{children}</nav>
    </div>
  </header>
}

export function ToolIntro({children,calculator,urdu}:Props){
  return <div className="tool-intro">
    <div>{children}</div>
    <InstallTool calculator={calculator} urdu={urdu}/>
  </div>
}

export function QuoteLink({children,href,id,urdu}:{children:ReactNode;href:string;id?:string;urdu?:boolean}){
  return <a className="tool-quote" href={href} id={id}>
    <span>{children}</span><span className="arrow-circle" aria-hidden="true">{urdu?'←':'→'}</span>
  </a>
}
