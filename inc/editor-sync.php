<?php
/** Register content-editor records without changing public routes or theme markup. */
defined( 'ABSPATH' ) || exit;

function stateart_editor_sync( $initial = false ) {
 $registry = (array) get_option( 'stateart_editor_pages', array() );
 $created = 0; $removed_hooks = array();
 // Existing live routes are being registered, not newly published: suppress only
 // IndexNow's transition listener during initial setup, and restore it in finally.
 {
  global $wp_filter;
  foreach ( ( $wp_filter['transition_post_status']->callbacks ?? array() ) as $priority => $callbacks ) {
   foreach ( $callbacks as $callback ) {
    $fn = $callback['function'];
    if ( 'wp_auto_add_pages_to_menu' === $fn || ( $initial && is_array($fn) && is_object($fn[0]) && false !== stripos(get_class($fn[0]),'indexnow') ) ) {
     $removed_hooks[] = array($fn,$priority,$callback['accepted_args']);
     remove_action('transition_post_status',$fn,$priority);
    }
   }
  }
 }
 try {
  $posts = get_posts(array('post_type'=>array('page','post'),'post_status'=>'publish','numberposts'=>-1,'orderby'=>'ID','order'=>'ASC'));
  foreach($posts as $post) {
   if($post->post_password)continue;
   $path=wp_parse_url(get_permalink($post),PHP_URL_PATH);
   if(!$path||strpos($path,'/urdu/')===0)continue;
   $registry[$path]=(int)$post->ID;
   update_post_meta($post->ID,'_stateart_editor_path',$path);
  }
  $routes=array('/case-studies/'=>'Case studies','/calculator/'=>'Stateart Smart Calculator');
  if(function_exists('stateart_cases'))foreach(stateart_cases() as $slug=>$case)$routes['/case-studies/'.$slug.'/']=$case['name']??$slug;
  foreach($routes as $path=>$title) {
   if(isset($registry[$path]))continue;
   $relative=trim($path,'/');$existing=get_page_by_path($relative,OBJECT,'page');
   // Never resurrect an owner-deleted, drafted or password-protected page.
   if($existing){if('publish'!==$existing->post_status||$existing->post_password)continue;$id=$existing->ID;}
   else {
    if(get_option('stateart_editor_deleted_'.md5($path)))continue;
    $parent_path=dirname($relative);$parent='.'===$parent_path?0:(int)($registry['/'.$parent_path.'/']??0);
    if('.'!==$parent_path&&!$parent)continue;
    $id=wp_insert_post(array('post_type'=>'page','post_status'=>'publish','post_name'=>basename($relative),'post_title'=>$title,'post_content'=>'','post_parent'=>$parent,'meta_input'=>array('_stateart_editor_path'=>$path,'_stateart_editor_virtual'=>1)),true);
    if(is_wp_error($id)||!$id)continue;
    $created++;
   }
   $registry[$path]=(int)$id;update_post_meta($id,'_stateart_editor_path',$path);
  }
  update_option('stateart_editor_pages',$registry,false);
 } finally {
  foreach($removed_hooks as $hook)add_action('transition_post_status',$hook[0],$hook[1],$hook[2]);
 }
 return array('registered'=>count($registry),'created'=>$created);
}

add_action('init',static function(){
 if(!wp_next_scheduled('stateart_editor_sync_daily'))wp_schedule_event(time()+300,'daily','stateart_editor_sync_daily');
},50);
add_action('stateart_editor_sync_daily',static function(){stateart_editor_sync(false);});
add_action('before_delete_post',static function($id){
 $path=get_post_meta($id,'_stateart_editor_path',true);
 if($path)update_option('stateart_editor_deleted_'.md5($path),1,false);
});
