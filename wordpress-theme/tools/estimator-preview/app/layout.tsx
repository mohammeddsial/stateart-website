import '../components/tools.css';
export const metadata={title:'Stateart Smart Estimator',robots:{index:false,follow:true},
  alternates:{canonical:'https://stateart.pk/calculator/'}};
export default function Layout({children}:{children:React.ReactNode}){
  return <html lang="en"><body>{children}</body></html>;
}
