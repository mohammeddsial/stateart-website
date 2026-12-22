import './globals.css';
export const viewport={themeColor:'#ffffff'};
export const metadata={title:"Stateart • Print & design estimator",manifest:'/estimator-preview/manifest.webmanifest',
icons:{apple:'/estimator-preview/icons/apple-touch-icon.png',icon:'/estimator-preview/icons/icon-192.png'},
appleWebApp:{capable:true,title:'Stateart Estimator'},robots:{index:false,follow:false}};
export default function Layout({children}:{children:React.ReactNode}){return <html lang="en"><head><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500&display=swap"/></head><body>{children}</body></html>}
