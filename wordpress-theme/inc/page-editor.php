<?php
/** Content-only controls for code-backed pages. Public markup is never rearranged. */
defined( 'ABSPATH' ) || exit;

function stateart_editor_registry() {
 return (array) get_option( 'stateart_editor_pages', array() );
}

function stateart_editor_path() {
 $path = defined( 'STATEART_URDU_PATH' ) ? STATEART_URDU_PATH : wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH );
 return '/' . trim( (string) $path, '/' ) . ( '/' === $path ? '' : '/' );
}

function stateart_editor_id() {
 // A query-string preview must never be mistaken for the home page.
 if ( function_exists('is_preview') && is_preview() && '/' === stateart_editor_path()
  && (int) get_queried_object_id() !== (int) get_option('page_on_front') ) return 0;
 $pages = stateart_editor_registry();
 return (int) ( $pages[ stateart_editor_path() ] ?? 0 );
}

/** Byte offsets let us replace values without reserializing or changing the layout. */
function stateart_editor_fields( $html, $calculator = false ) {
 $picture_sources = array(); $fields = array(); $stack = array(); $counts = array(); $heading = 'Page introduction';
 $pattern = '~<!--[\s\S]*?-->|<(script|style|noscript|svg|form|canvas)\b[^>]*>[\s\S]*?</\1\s*>|<(?:[^>"\x27]|"[^"]*"|\x27[^\x27]*\x27)+>|[^<]+|<~i';
 preg_match_all( $pattern, $html, $tokens, PREG_OFFSET_CAPTURE | PREG_SET_ORDER );
 foreach ( $tokens as $token ) {
  $raw = $token[0][0]; $offset = $token[0][1];
  if ( ! empty( $token[1][0] ) || 0 === strpos( $raw, '<!--' ) ) continue;
  if ( preg_match( '~^</([a-z0-9:-]+)~i', $raw, $close ) ) {
   for ( $i = count( $stack ) - 1; $i >= 0; $i-- ) {
    if ( $stack[$i]['tag'] === strtolower( $close[1] ) ) { $stack = array_slice( $stack, 0, $i ); break; }
   }
   continue;
  }
  if ( preg_match( '~^<([a-z0-9:-]+)\b~i', $raw, $open ) ) {
   $tag = strtolower( $open[1] );
   if ( 'picture' === $tag ) $picture_sources = array();
   $parent = implode( '/', array_column( $stack, 'key' ) );
   $position_key = $parent . '/' . $tag;
   $counts[$position_key] = ( $counts[$position_key] ?? 0 ) + 1;
   $key = $position_key . '[' . $counts[$position_key] . ']';
   preg_match_all( '~(?<![\w:-])(src|href|alt|poster|srcset)\s*=\s*(["\x27])(.*?)\2~is', $raw, $attrs, PREG_OFFSET_CAPTURE | PREG_SET_ORDER );
   $set = array(); foreach ( $attrs as $attr ) $set[strtolower($attr[1][0])] = $attr;
   if ( 'source' === $tag && isset( $set['srcset'] ) && 'picture' === ( end($stack)['tag'] ?? '' ) ) {
    $picture_sources[] = array( $set['srcset'][3][1] + $offset, strlen( $set['srcset'][3][0] ) );
   }
   foreach ( $set as $name => $attr ) {
    if ( 'srcset' === $name || ! in_array( $tag, array('a','img','video','source'), true ) ) continue;
    if ( 'href' === $name && ( 'a' !== $tag || preg_match( '~\bdata-brief\b~', $raw ) ) ) continue;
    if ( 'alt' === $name && 'img' !== $tag ) continue;
    $default = html_entity_decode( $attr[3][0], ENT_QUOTES | ENT_HTML5, 'UTF-8' );
    $id = substr( hash( 'sha256', $key . '@' . $name . '|' . $default ), 0, 24 );
    $type = 'alt' === $name ? 'text' : ( in_array($name,array('src','poster'),true) ? 'image' : 'url' );
    $field = array('id'=>$id,'type'=>$type,'label'=>ucfirst($name).' · '.$tag,'group'=>$heading,'default'=>$default,'offset'=>$offset+$attr[3][1],'length'=>strlen($attr[3][0]));
    if ( 'src' === $name && isset($set['srcset']) ) $field['srcset'] = array($offset+$set['srcset'][3][1],strlen($set['srcset'][3][0]));
    if ( 'src' === $name && 'img' === $tag && 'picture' === ( end($stack)['tag'] ?? '' ) ) {
     $field['alternates'] = $picture_sources; $picture_sources = array();
    }
    if ( 'poster' === $name && preg_match( '~\sdata-mobile-poster=(["\x27])(.*?)\1~i', $raw, $mobile, PREG_OFFSET_CAPTURE ) ) {
     $field['alternates'][] = array( $offset + $mobile[2][1], strlen( $mobile[2][0] ) );
    }
    $fields[] = $field;
   }
   if ( ! in_array($tag,array('area','base','br','col','embed','hr','img','input','link','meta','param','source','track','wbr'),true) && ! preg_match('~/\s*>$~',$raw) ) {
    $stack[] = array('tag'=>$tag,'key'=>$tag.'['.$counts[$position_key].']','translatable'=>(bool)preg_match('~\bdata-t=~',$raw));
   }
   continue;
  }
  if ( '<' === substr($raw,0,1) ) continue;
  $decoded = html_entity_decode( $raw, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
  $default = preg_replace( '/^\s+|\s+$/u', '', $decoded );
  if ( '' === $default || ! preg_match('/[\pL\pN]/u',$default) ) continue;
  $path = implode('/',array_column($stack,'key'));
  $id = substr(hash('sha256',$path.'|text|'.$default),0,24);
  // Repeated text siblings can share a tag path; keep their controls distinct.
  $occurrence = $counts['text:'.$id] = ($counts['text:'.$id] ?? 0)+1;
  $id .= '-'.$occurrence;
  $current = end($stack);
  if($calculator && $current && empty($current['translatable']) && 'a'!==$current['tag'])continue;
  if ( $current && in_array($current['tag'],array('h1','h2','h3'),true) ) $heading = mb_substr($default,0,100);
  preg_match('/^(\s*)[\s\S]*?(\s*)$/u',$raw,$space);
  $fields[] = array('id'=>$id,'type'=>'text','label'=>mb_substr($default,0,90),'group'=>$heading,'default'=>$default,'offset'=>$offset,'length'=>strlen($raw),'prefix'=>$space[1]??'','suffix'=>$space[2]??'');
 }
 return $fields;
}

function stateart_editor_safe_url( $value ) {
 $value = trim( (string) $value );
 if ( '' === $value ) return '';
 if ( preg_match('~^(?:https?://|mailto:|tel:|/(?!/)|\#)~i',$value) ) return esc_url_raw($value,array('http','https','mailto','tel'));
 return null;
}

function stateart_editor_replace( $html, $fields, $values ) {
 $changes = array();
 foreach ( $fields as $field ) {
  if ( ! array_key_exists($field['id'],$values) || (string)$values[$field['id']] === $field['default'] ) continue;
  $value = (string)$values[$field['id']];
  if ( in_array($field['type'],array('url','image'),true) ) {
   $value = stateart_editor_safe_url($value);
   if ( null === $value ) continue;
   $value = esc_attr($value);
   foreach ( $field['alternates'] ?? array() as $alternate ) $changes[] = array( $alternate[0], $alternate[1], $value );
   if ( isset($field['srcset']) ) $changes[] = array($field['srcset'][0],$field['srcset'][1],'');
  } else {
   $value = ($field['prefix']??'').esc_html($value).($field['suffix']??'');
  }
  $changes[] = array($field['offset'],$field['length'],$value);
 }
 usort($changes,static function($a,$b){return $b[0]<=>$a[0];});
 foreach($changes as $change) $html=substr_replace($html,$change[2],$change[0],$change[1]);
 return $html;
}

function stateart_editor_clean_values( $value ) {
 if ( ! is_array($value) || count($value)>2000 ) return array();
 $clean=array();
 foreach($value as $key=>$text) {
  if ( ! is_scalar($text) || ! preg_match('/^(?:[a-f0-9]{24}(?:-\d+)?|media_[a-f0-9]{24}|seo_title|seo_description)$/D',(string)$key) ) continue;
  $clean[$key]=mb_substr(sanitize_textarea_field((string)$text),0,12000);
 }
 return $clean;
}

/** Only the content region is editable. Header, footer, CSS and scripts stay in code. */
function stateart_editor_output( $html, $post_id, $scope = 'main' ) {
 $scope = 'body' === $scope ? 'body' : 'main';
 if ( ! preg_match('~<'.$scope.'\b[^>]*>[\s\S]*?</'.$scope.'>~i',$html,$match,PREG_OFFSET_CAPTURE) ) return $html;
 $main=$match[0][0]; $offset=$match[0][1];
 $fields=stateart_editor_fields($main,'body'===$scope);
 $hash=hash('sha256',$main);
 if ( function_exists( 'sa_visual_capture' ) ) sa_visual_capture( $post_id, $html, $main, $scope, $hash );
 if ( get_post_meta($post_id,'_stateart_editor_source_hash',true)!==$hash ) {
  $public=array_map(static function($field){return array_intersect_key($field,array_flip(array('id','type','label','group','default')));},$fields);
  update_post_meta($post_id,'_stateart_editor_fields',$public);
  update_post_meta($post_id,'_stateart_editor_source_hash',$hash);
 }
 $raw_values=get_post_meta($post_id,'_stateart_editor_values',true);
 $values=is_array($raw_values)?$raw_values:array();
 if ( ! $values ) return $html;
 $new=stateart_editor_replace($main,$fields,$values);
 $html=substr_replace($html,$new,$offset,strlen($main));
 // Keep visible service introductions and FAQ answers consistent after content edits.
 if ( $new!==$main && class_exists('DOMDocument') ) {
  $dom=new DOMDocument();$old=libxml_use_internal_errors(true);
  $dom->loadHTML('<?xml encoding="utf-8" ?>'.$new);libxml_clear_errors();libxml_use_internal_errors($old);
  $xpath=new DOMXPath($dom);$questions=array();
  // Exclude decorative toggle icons, and keep the Urdu reading panel out of the answers.
  foreach($xpath->query('//summary//*[@aria-hidden="true"]') as $hidden)$hidden->parentNode->removeChild($hidden);
  $has_faq=(bool)$xpath->query('//section[contains(concat(" ",normalize-space(@class)," ")," faq ") or @id="faq"]')->length;
  foreach($xpath->query('//section[contains(concat(" ",normalize-space(@class)," ")," faq ") or @id="faq"]//details[not(contains(concat(" ",normalize-space(@class)," ")," jr-urdu "))]') as $details) {
   $summary=$xpath->query('./summary',$details)->item(0);if(!$summary)continue;
   $question=trim($summary->textContent);$answer='';
   foreach($details->childNodes as $child)if($child!==$summary)$answer.=' '.$child->textContent;
   $answer=trim(preg_replace('/\s+/u',' ',$answer));
   if($question&&$answer)$questions[]=array('@type'=>'Question','name'=>$question,'acceptedAnswer'=>array('@type'=>'Answer','text'=>$answer));
  }
  $topic=(bool)$xpath->query('//div[contains(concat(" ",normalize-space(@class)," ")," service-intro ")]')->length;
  $service=$topic || $xpath->query('//section[contains(concat(" ",normalize-space(@class)," ")," svc-hero ")]')->length;
  $heading=$service?trim($xpath->evaluate('string(//h1)')):'';
  $lead=$service?trim($xpath->evaluate('string(//p[contains(concat(" ",normalize-space(@class)," ")," cs-lead ")])')):'';
  $html=preg_replace_callback('~(<script\b[^>]*type=["\x27]application/ld\+json["\x27][^>]*>)([\s\S]*?)(</script>)~i',static function($m)use($questions,$has_faq,$topic,$heading,$lead){
   $data=json_decode($m[2],true);if(!isset($data['@graph']))return $m[0];
   foreach($data['@graph'] as $key=>&$node){
    if($has_faq && ($node['@type']??'')==='FAQPage'){
     if($questions)$node['mainEntity']=$questions;
     elseif(isset($node['url'])){$node['@type']='WebPage';unset($node['mainEntity']);}
     else unset($data['@graph'][$key]);
    }
    if($has_faq && !$questions && str_ends_with($node['hasPart']['@id']??'','#faq'))unset($node['hasPart']);
    if($heading && ($node['@type']??'')==='Service'){
     $node['name']=$heading;
     if($topic)$node['serviceType']=preg_replace('/ in Lahore$/','',$heading);
     if($lead)$node['description']=$lead;
     else unset($node['description']);
    }
   }
   unset($node);
   $data['@graph']=array_values($data['@graph']);
   return $m[1].wp_json_encode($data,JSON_HEX_TAG|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE).$m[3];
  },$html);
 }
 foreach(array('seo_title'=>'title','seo_description'=>'description')as$key=>$name){
  if(!isset($values[$key])||''===trim($values[$key]))continue;
  $value=$values[$key];
  if('title'===$name)$html=preg_replace_callback('~<title>[\s\S]*?</title>~i',static function()use($value){return '<title>'.esc_html($value).'</title>';},$html,1);
  $html=preg_replace_callback('~<meta\b[^>]*(?:name|property)=["\x27](?:'.('title'===$name?'(?:og|twitter):title':'description|(?:og|twitter):description').')["\x27][^>]*>~i',static function($m)use($value){return preg_replace_callback('~content=(["\x27])[\s\S]*?\1~i',static function()use($value){return 'content="'.esc_attr($value).'"';},$m[0]);},$html);
 }
 // Search metadata describes the same edited page, without changing business data.
 $html=preg_replace_callback('~(<script\b[^>]*type=["\x27]application/ld\+json["\x27][^>]*>)([\s\S]*?)(</script>)~i',static function($m)use($values){
  $data=json_decode($m[2],true);if(!isset($data['@graph']))return $m[0];
  foreach($data['@graph']as &$node){
   $type=(array)($node['@type']??array());
   if(in_array('WebPage',$type,true)||(in_array('FAQPage',$type,true)&&isset($node['url']))){
    if(!empty($values['seo_title']))$node['name']=$values['seo_title'];
    if(!empty($values['seo_description']))$node['description']=$values['seo_description'];
   }elseif(array_intersect($type,array('Service','CreativeWork'))&&!empty($values['seo_description']))$node['description']=$values['seo_description'];
  }
  return $m[1].wp_json_encode($data,JSON_HEX_TAG|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE).$m[3];
 },$html);
 return $html;
}

function stateart_editor_calculator_html($html){
 $registry=stateart_editor_registry();$id=(int)($registry['/calculator/']??0);
 return $id?stateart_editor_output($html,$id,'body'):$html;
}

// An owner-unpublished managed route must not fall back to its old code page.
add_action('template_redirect',static function(){
 if(is_admin()||is_preview())return;
 $id=stateart_editor_id();
 if($id && 'publish'!==get_post_status($id)){
  status_header(404);nocache_headers();
  wp_die(esc_html__('This page is not available.','stateart'),esc_html__('Page not found','stateart'),array('response'=>404));
 }
},1);

add_action('template_redirect',static function(){
 if(is_admin()||is_404()||is_feed()||is_search()||'GET'!==($_SERVER['REQUEST_METHOD']??'GET'))return;
 $id=stateart_editor_id();if(!$id||'publish'!==get_post_status($id))return;
 ob_start(static function($html)use($id){return stateart_editor_output($html,$id);});
},5);

add_action('init',static function(){
 foreach(array('page','post')as$type){
  add_post_type_support($type,'custom-fields');
  register_post_meta($type,'_stateart_editor_values',array('single'=>true,'type'=>'object','default'=>new stdClass(),'revisions_enabled'=>true,'show_in_rest'=>array('schema'=>array('type'=>'object','additionalProperties'=>array('type'=>'string'))),'sanitize_callback'=>'stateart_editor_clean_values','auth_callback'=>static function($allowed,$key,$id){return current_user_can('edit_post',$id);}));
 }
});

add_action('add_meta_boxes',static function($type,$post){
 if(!in_array($type,array('page','post'),true)||!get_post_meta($post->ID,'_stateart_editor_path',true))return;
 add_meta_box('stateart-content-editor','Stateart page content — design protected','stateart_editor_box',$type,'normal','high',array('__block_editor_compatible_meta_box'=>true));
},10,2);

function stateart_editor_box($post){
 wp_nonce_field('stateart_editor_'.$post->ID,'stateart_editor_nonce');
 $raw_fields=get_post_meta($post->ID,'_stateart_editor_fields',true);
 if(!is_array($raw_fields)||!$raw_fields){
  $path=get_post_meta($post->ID,'_stateart_editor_path',true);
  if($path && 'publish'===$post->post_status){
   wp_safe_remote_get(add_query_arg('sa-editor-warm','editor-open',home_url($path)),array('timeout'=>10,'headers'=>array('Cache-Control'=>'no-cache')));
   $raw_fields=get_post_meta($post->ID,'_stateart_editor_fields',true);
  }
 }
 $fields=is_array($raw_fields)?array_values(array_filter($raw_fields,static function($field){return is_array($field)&&isset($field['id'],$field['type'],$field['default']);})):array();
 $fields[]=array('id'=>'seo_title','type'=>'text','label'=>'SEO / browser title (optional override)','group'=>'Search appearance','default'=>'');
 $fields[]=array('id'=>'seo_description','type'=>'text','label'=>'Meta description (optional override)','group'=>'Search appearance','default'=>'');
 $raw_values=get_post_meta($post->ID,'_stateart_editor_values',true);
 $data=array('fields'=>$fields,'values'=>is_array($raw_values)?$raw_values:array());
 echo '<p>Edit the text, images, FAQ answers and links below, then click Update. The current theme layout, colors, fonts and animations are protected. Reset restores a field to its theme default.</p>';
 echo '<p>Page blocks above are additional content where the template supports them. Use this content panel to edit the existing page sections. English and expandable Urdu story fields are listed separately.</p>';
 echo '<div id="stateart-page-editor"></div><input type="hidden" name="stateart_editor_values" id="stateart-editor-values" value="'.esc_attr(wp_json_encode($data['values'])).'">';
 echo '<script type="application/json" id="stateart-editor-data">'.wp_json_encode($data,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT).'</script>';
}

add_action('admin_enqueue_scripts',static function($hook){
 if(!in_array($hook,array('post.php','post-new.php'),true))return;
 $id=(int)($_GET['post']??0);if(!$id||!get_post_meta($id,'_stateart_editor_path',true))return;
 wp_enqueue_media();
 wp_enqueue_script('stateart-page-editor',get_template_directory_uri().'/assets/js/page-editor.js',array('wp-data'),filemtime(get_template_directory().'/assets/js/page-editor.js'),true);
});

add_action('save_post',static function($id){
 if(!isset($_POST['stateart_editor_nonce'],$_POST['stateart_editor_values'])||!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['stateart_editor_nonce'])),'stateart_editor_'.$id)||!current_user_can('edit_post',$id)||wp_is_post_revision($id)||wp_is_post_autosave($id))return;
 $value=json_decode(wp_unslash($_POST['stateart_editor_values']),true);
 if(is_array($value))update_post_meta($id,'_stateart_editor_values',stateart_editor_clean_values($value));
});

function stateart_editor_purge($meta_id,$id,$key){
 if('_stateart_editor_values'!==$key)return;
 clean_post_cache($id);
 $path=get_post_meta($id,'_stateart_editor_path',true);
 if($path){do_action('litespeed_purge_url',home_url($path));do_action('litespeed_purge_url',home_url('/urdu'.$path));}
 if('/'===$path||0===strpos((string)$path,'/services/'))do_action('litespeed_purge_url',home_url('/llms.txt'));
}
foreach(array('added_post_meta','updated_post_meta','deleted_post_meta')as$hook)add_action($hook,'stateart_editor_purge',10,3);

add_filter('wp_sitemaps_posts_query_args',static function($args,$type){
 if('page'===$type)$args['meta_query'][]=array('key'=>'_stateart_editor_virtual','compare'=>'NOT EXISTS');
 return $args;
},10,2);

add_action('admin_bar_menu',static function($bar){
 if(is_admin())return;$id=stateart_editor_id();if(!$id||!current_user_can('edit_post',$id))return;
 $bar->add_node(array('id'=>'stateart-edit-content','title'=>'Edit page content','href'=>get_edit_post_link($id)));
},90);
