<?php
define( 'ABSPATH', __DIR__ );
$filters = array();
function add_action($tag, $callback, $priority=10, ...$args) {global $actions; $actions[$tag][$priority]=$callback;}
function get_queried_object_id(){global $queried;return $queried;}
function is_preview(){global $preview;return $preview;}
function is_page(){return true;}
function current_user_can(...$args){return true;}
function add_filter($name,$callback,...$args) {global $filters; $filters[$name]=$callback;}
function get_option($key,$default=false){return 'sa_printing_pilot_id'===$key ? 12 : $default;}
function esc_html($s){return htmlspecialchars($s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function esc_attr($s){return esc_html($s);}
function esc_url_raw($s,$protocols=[]){return $s;}
function sanitize_textarea_field($s){return strip_tags($s);}
function wp_attachment_is_image($id){return 88===$id;}
function wp_get_attachment_image_url($id,$size){return '/images/new.webp';}
function check($pass,$case){if(!$pass)throw new Exception($case);}
require ($argv[2]??dirname(__DIR__)).'/inc/page-editor.php';
require dirname(__DIR__).'/inc/printing-pilot/pilot.php';
$html = '<main id="main"><section><h1><span>Printing</span> company in Lahore</h1></section> <section><a href="/old.webp" data-lb="0"><img src="/old.webp" srcset="/old.webp 2x" alt="Project"></a></section></main>';
foreach(array_filter(array($html,isset($argv[1])?file_get_contents($argv[1]):'')) as $main){
 $parts = sa_printing_parts($main);
 check(count($parts)===($main===$html?2:14),'section boundaries');
 $out='';$photos=0;$texts=0;
 foreach($parts as $part){
  $out.=sa_printing_render_part($part,[]);
  $model=sa_printing_model($part);
  foreach($model['defaults'] as $key=>$value)check(substr_count($model['markup'],$key)===1,'field annotated once');
  $texts+=substr_count($model['markup'],'data-run=');
  $photos+=count($model['photos']);
  foreach($model['photos'] as $key=>$pair){
   $changed=sa_printing_render_part($part,['media'=>[$key=>88]]);
   check(str_contains($changed,'src="/images/new.webp"')&&str_contains($changed,'href="/images/new.webp"'),'photo and lightbox');
   check(sa_printing_render_part($part,['values'=>[$key=>'https://example.com/x',$pair['link']=>'https://example.com/x'],'media'=>[$key=>89]])===$part,'reject invalid photo IDs');
  }
 }
 check($photos===substr_count($main,'<img '),'all photos editable');
 check('<main id="main">'.$out.'</main>'===$main,'unchanged HTML');
 $field=stateart_editor_fields($parts[0])[0]['id'];
 $result=sa_printing_render_part($parts[0],['values'=>[$field=>'Proof & test<script></script>']]);
 check(str_contains($result,'Proof &amp; test') && !str_contains($result,'<script>'),'editable escaped title');
 echo count($parts)." sections, $texts text runs, $photos photos. Default markup identical.\n";
}
foreach ([12,175,0] as $id) {
 $data=$filters['wp_insert_post_data'](['post_type'=>'page','post_status'=>'publish'],['ID'=>$id]);
 check(($id===12?'draft':'publish')===$data['post_status'],'draft only');
}
foreach ([[175,true,false],[12,false,false],[12,true,true]] as [$queried,$preview,$expected]) {
 unset($filters['option_stateart_editor_pages']);
 $actions['template_redirect'][0]();
 check(isset($filters['option_stateart_editor_pages'])===$expected,'preview isolated only on pilot');
}
echo "PASS\n";
