'use client';

import {useEffect,useState} from 'react';
import {Download} from 'lucide-react';

type InstallEvent = Event & {prompt:()=>Promise<void>;userChoice:Promise<{outcome:string}>};

export default function InstallTool({calculator=false,urdu=false}:{calculator?:boolean;urdu?:boolean}){
  const name=calculator?'calculator':'estimator';
  const [installed,setInstalled]=useState(false);
  const [prompt,setPrompt]=useState<InstallEvent>();
  const [guide,setGuide]=useState(false);
  const [apple,setApple]=useState(false);
  useEffect(()=>{
    const standalone=matchMedia('(display-mode: standalone)');
    const check=()=>setInstalled(standalone.matches || !!(navigator as Navigator & {standalone?:boolean}).standalone);
    check();
    setApple(/iPhone|iPad|iPod/.test(navigator.userAgent) || (navigator.platform==='MacIntel' && navigator.maxTouchPoints>1));
    const offer=(event:Event)=>{event.preventDefault();setPrompt(event as InstallEvent)};
    const done=()=>setInstalled(true);
    standalone.addEventListener('change',check);
    window.addEventListener('beforeinstallprompt',offer);
    window.addEventListener('appinstalled',done);
    if('serviceWorker' in navigator && process.env.NODE_ENV==='production'){
      navigator.serviceWorker.register(calculator?'sw.js':'/estimator-preview/sw.js').catch(()=>{ /* Browser menu remains available. */ });
    }
    return ()=>{
      standalone.removeEventListener('change',check);
      window.removeEventListener('beforeinstallprompt',offer);
      window.removeEventListener('appinstalled',done);
    };
  },[calculator]);
  async function install(){
    if(guide || !prompt){setGuide(!guide);return}
    setPrompt(undefined);
    try{
      await prompt.prompt();
      if((await prompt.userChoice).outcome==='accepted')setInstalled(true);
    }catch{setGuide(true)}
  }
  if(installed)return null;
  return <div className="install-tool">
    <button type="button" onClick={install} aria-expanded={guide} aria-controls="install-guide">
      <Download size={16} aria-hidden="true"/>{urdu?'کیلکولیٹر انسٹال کریں':'Install '+name}
    </button>
    <p id="install-guide" hidden={!guide} role="status">{urdu ? (apple ? 'سفاری میں شیئر اور پھر ہوم اسکرین پر شامل کریں دبائیں۔' : 'براؤزر کے مینو سے ایپ انسٹال کریں یا ہوم اسکرین پر شامل کریں۔') : apple
      ? 'Open in Safari, tap Share, choose Add to Home Screen, then tap Add.'
      : 'Open the Chrome or Edge menu and choose Install app or Add to Home screen. If neither appears, check whether the app is already installed or bookmark this page.'}</p>
  </div>
}
