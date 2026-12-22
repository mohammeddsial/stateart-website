<?php
// In-memory replies only. No webhook send calls or live phone records.
if ( PHP_SAPI !== 'cli' || defined( 'ABSPATH' ) ) exit;
const ABSPATH = __DIR__, HOUR_IN_SECONDS = 3600, DAY_IN_SECONDS = 86400;
function add_action(...$args){}
function add_filter(...$args){}
function wp_salt(){return 'fixture';}
function home_url($path){return 'https://example.invalid'.$path;}
function set_transient($k,$v,$seconds){$GLOBALS['cache'][$k]=$v;}
function get_transient($k){return $GLOBALS['cache'][$k]??false;}
require dirname(__DIR__).'/inc/whatsapp.php';
function reply($choice,$text=''){
 return stateart_wa_reply('fixture-user',['interactive'=>['list_reply'=>['id'=>$choice]],'text'=>['body'=>$text],'timestamp'=>time()]);
}
function ensure($ok){if(!$ok)throw new RuntimeException('Menu assertion failed');}
$welcome=reply('','Hi')['interactive'];
foreach(stateart_wa_sources() as $slug) ensure(reply('',"Hi [SA:$slug]")['interactive']===$welcome);
ensure(reply('','Hi Stateart, I would like to discuss a project. [SA:website]')['interactive']===$welcome);
ensure($welcome['type']==='list' && $welcome['action']['button']==='Choose an option');
$message=$welcome['body']['text'];
ensure(str_starts_with($message,'Assalam o Alaikum!') && strlen($message)<=1024);
ensure(substr_count($message,'• ')===7 && str_contains($message,home_url('/services/')));
ensure(array_column($welcome['action']['sections'][0]['rows'],'id')===['services','quote','calculator','portfolio','status','team','ur']);
foreach(['HELLO!','hey','MENU','start'] as $word)ensure(reply('',$word)['interactive']===$welcome);
ensure(reply('ur')['interactive']['body']['text']==='اسٹیٹ آرٹ میں خوش آمدید۔ ہم آپ کی کیا مدد کر سکتے ہیں؟');
ensure(reply('en')['interactive']===$welcome);
foreach(['en','ur'] as $language){
 $main=reply($language)['interactive']['action']['sections'][0]['rows'];
 ensure(in_array('calculator',array_column($main,'id'),true));
 $path=$language==='ur'?'/urdu/calculator/':'/calculator/';
 $n=0;
 foreach(stateart_wa_catalog() as $group){
  foreach($group[2] as $slug=>$name){
   $rows=reply('service:'.$slug)['interactive']['action']['sections'][0]['rows'];
   ensure($rows[0]['id']==='calculate:'.$slug);
   $body=reply($rows[0]['id'])['text']['body'];
   ensure(str_contains($body,$path.'?tab='.$slug.'#wa=')&&!str_contains($body,'fixture-user'));
   ensure(preg_match('/#wa=([a-f0-9]{32})$/',$body,$m) && get_transient('sa_wa_ref_'.$m[1])[0]==='fixture-user');
   $n++;
  }
 }
 ensure($n===26);
 foreach(['estimator','smart estimator','calculator'] as $word)ensure(str_contains(reply('',$word)['text']['body'],$path.'#wa='));
 ensure(str_contains(reply('calculator')['text']['body'],$path.'#wa='));
}
ensure(reply('','a question for staff')===null);
echo "PASS: Smart Estimator direct entry, 26 service links and private references in both WhatsApp languages.\n";
