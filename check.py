import json,os,re,subprocess,time,urllib.request,urllib.error,signal
os.makedirs('out',exist_ok=True)
sh=lambda *a:subprocess.run(a,capture_output=True,text=True)
devs=json.loads(sh('xcrun','simctl','list','devices','available','-j').stdout)['devices']
pick=[(tuple(map(int,re.findall(r'\d+',k.split('iOS')[-1]))),k,d) for k,l in devs.items() if 'iOS' in k for d in l if re.search(r'iPhone \d+ Pro Max$',d['name'])]
ver,_,dev=max(pick,key=lambda x:x[0]);udid=dev['udid'];print('device',dev['name'],'iOS',ver,flush=True)
sh('xcrun','simctl','boot',udid);sh('xcrun','simctl','bootstatus',udid,'-b')
drv=subprocess.Popen(['safaridriver','-p','4444']);time.sleep(3)
def call(m,p,b=None,t=240):
    r=urllib.request.Request('http://localhost:4444'+p,method=m,data=None if b is None else json.dumps(b).encode(),headers={'Content-Type':'application/json'})
    try:return json.load(urllib.request.urlopen(r,timeout=t))['value']
    except urllib.error.HTTPError as e:raise SystemExit('driver: '+e.read().decode()[:600])
s=call('POST','/session',{'capabilities':{'alwaysMatch':{'browserName':'Safari','platformName':'iOS','safari:useSimulator':True,'safari:deviceUDID':udid}}});S='/session/'+s['sessionId'];print({k:s['capabilities'].get(k) for k in('browserVersion','safari:platformVersion')},flush=True)
js=lambda c,*a:call('POST',S+'/execute/sync',{'script':c,'args':list(a)})
shot=lambda n:sh('xcrun','simctl','io',udid,'screenshot','out/'+n+'.png')
STATE="""return [...document.querySelectorAll('.svc-slide')].map((s,i)=>{const v=s.querySelector('video');return v?{card:i+1,ready:v.readyState,net:v.networkState,err:v.error&&v.error.code,paused:v.paused,t:+v.currentTime.toFixed(1),src:v.currentSrc.split('/').pop()}:{card:i+1,photo:s.querySelector('img:not(.svc-fill)').naturalWidth}})"""
GO="""const f=document.querySelector('.svc-full'),s=f.querySelector('.svc-slide');scrollTo({top:f.getBoundingClientRect().top+scrollY+arguments[0]*(s.offsetHeight+parseFloat(getComputedStyle(s).marginBottom))+20,behavior:'instant'})"""
call('POST',S+'/url',{'url':'https://stateart.pk/'});time.sleep(12);shot('00-top')
print('layout',js("return {cls:document.querySelector('.svc-full').className,w:innerWidth,h:innerHeight,ua:navigator.userAgent,hero:[...document.querySelectorAll('.hero-video')].map(v=>[v.readyState,v.paused,v.currentTime])}"),flush=True)
rec=subprocess.Popen(['xcrun','simctl','io',udid,'recordVideo','--codec','h264','-f','out/scroll.mp4']);time.sleep(2)
for i in range(6):
    js(GO,i);time.sleep(.6);shot(f'{i+1}-early');time.sleep(3.5);shot(f'{i+1}-settled');print('card',i+1,js(STATE)[i],flush=True)
# smooth fast flicks up and down
FL="""const [i,ms]=arguments,f=document.querySelector('.svc-full'),s=f.querySelector('.svc-slide'),to=f.getBoundingClientRect().top+scrollY+i*(s.offsetHeight+parseFloat(getComputedStyle(s).marginBottom))+20,a=scrollY,b=performance.now(),g=t=>{const q=Math.min(1,(t-b)/ms),e=1-(1-q)**3;scrollTo({top:a+(to-a)*e,behavior:'instant'});if(q<1)requestAnimationFrame(g)};requestAnimationFrame(g)"""
for n,(i,ms) in enumerate([(0,900),(5,1200),(0,900),(3,700)]):
    js(FL,i,ms);time.sleep(.35);shot(f'flick-{n+1}-mid');time.sleep(2);shot(f'flick-{n+1}-end')
# does a film repeat after it ends?
js(GO,5);time.sleep(14);print('repeat',js(STATE)[5],flush=True)
rec.send_signal(signal.SIGINT);rec.wait(60);call('DELETE',S);drv.terminate()
