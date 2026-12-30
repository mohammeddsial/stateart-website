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
function stateart_services_page(){return (object)['ID'=>5,'post_status'=>'publish','post_password'=>''];}
function stateart_topics(){return ['digital-marketing'=>['parent'=>'media-planning']];}
function get_pages($args){
 ensure($args['parent']===5 && $args['post_status']==='publish');
 return $GLOBALS['pages'];
}
function wp_strip_all_tags($text,$remove_breaks){return strip_tags($text);}
function stateart_ur_text($name){return $name==='Media planning'?'میڈیا پلاننگ':$name;}
function fixture_page($id,$name,$password=''){
 return (object)['post_name'=>$id,'post_title'=>$name,'post_password'=>$password];
}
$pages=[];
require dirname(__DIR__).'/inc/estimator-services.php';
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
ensure(array_column($welcome['action']['sections'][0]['rows'],'id')===['services','service:architectural-models','quote','calculator','portfolio','status','team','ur']);
foreach(['HELLO!','hey','MENU','start'] as $word)ensure(reply('',$word)['interactive']===$welcome);
ensure(reply('ur')['interactive']['body']['text']==='اسٹیٹ آرٹ میں خوش آمدید۔ ہم آپ کی کیا مدد کر سکتے ہیں؟');
ensure(reply('en')['interactive']===$welcome);
foreach(['en','ur'] as $language){
 $main=reply($language)['interactive']['action']['sections'][0]['rows'];
 $shortcut=menu_ids(reply('menu'))[1];
 ensure($shortcut==='service:architectural-models');
 ensure($main[1]['title']===($language==='ur'?'آرکیٹیکچرل ماڈلز':'Architectural Models'));
 ensure(in_array($shortcut,menu_ids(reply('group:build')),true));
 $actions=menu_ids(reply($shortcut));
 ensure($actions[0]==='calculate:architectural-models' && $actions[1]==='details:architectural-models');
 ensure(str_contains(reply($actions[1])['text']['body'],home_url(($language==='ur'?'/urdu':'').'/services/architectural-models/')));
 ensure(menu_ids(reply('menu'))===menu_ids(reply($language)));
 ensure(in_array('calculator',array_column($main,'id'),true));
 $path=$language==='ur'?'/urdu/estimator/':'/estimator/';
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
function menu_ids($reply){
 $rows=$reply['interactive']['action']['sections'][0]['rows'];
 ensure(count($rows)<=10 && count($rows)===count(array_unique(array_column($rows,'id'))));
 foreach($rows as $row){
  ensure(strlen($row['id'])<=200 && preg_match_all('/./us',$row['title'])<=24);
  ensure(preg_match_all('/./us',$row['description']??'')<=72);
 }
 return array_column($rows,'id');
}
$pages=[
 fixture_page('media-planning','Media planning in Lahore'),
 fixture_page('digital-marketing','Digital marketing'),
 fixture_page('printing','Printing'),
 fixture_page('smd-screens','SMD'),
 fixture_page('flex-printing','Flex'),
 fixture_page('internal','Hidden','private'),
];
foreach(['en','ur'] as $lang){
 reply($lang);
 $prefix=$lang==='ur'?'/urdu':'';
 $category=menu_ids(reply('quote'));
 ensure(in_array('group:media',$category,true) && !in_array('group:other',$category,true));
 ensure($category===menu_ids(reply('services')) && $category===menu_ids(reply('','Get a quotation')));
 ensure(menu_ids(reply('group:media'))===['service:media-planning','service:digital-marketing','menu']);
 $media=reply('service:media-planning');
 ensure($media===reply('','Media Planning'));
 ensure($media['interactive']['body']['text']===($lang==='ur'?'میڈیا پلاننگ':'Media planning'));
 $actions=menu_ids($media);
 ensure(str_contains(reply($actions[0])['text']['body'],$prefix.'/estimator/?tab=media-planning#wa='));
 ensure(str_contains(reply($actions[1])['text']['body'],$prefix.'/services/media-planning/'));
}
for($i=0;$i<16;$i++)$pages[]=fixture_page('new-'.$i,'Test | خدمات '.str_repeat('ڈیزائن ',20).$i);
$long=str_repeat('a',198);
$pages[]=fixture_page($long,'Custom service');
ensure(in_array('group:other',menu_ids(reply('services')),true));
$first=menu_ids(reply('group:other'));
$middle=menu_ids(reply('group:other:1'));
$last=menu_ids(reply('group:other:2'));
ensure(in_array('group:other:1',$first,true) && in_array('group:other:0',$middle,true));
ensure(in_array('group:other:2',$middle,true) && !in_array('group:other:3',$last,true));
ensure(in_array('service:new-15',$last,true));
ensure(str_contains(reply(menu_ids(reply($last[2]))[0])['text']['body'],'?tab='.$long.'#wa='));
$pages=[];
ensure(!in_array('group:other',menu_ids(reply('services')),true));
ensure(!in_array('group:media',menu_ids(reply('services')),true));
ensure(!isset(reply('calculate:media-planning')['text']));
echo "PASS: WordPress services, English and Urdu media menus, pagination, long labels, removal and links.\n";
