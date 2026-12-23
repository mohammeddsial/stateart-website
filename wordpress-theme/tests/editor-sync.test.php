<?php
define('ABSPATH',__DIR__);define('OBJECT','OBJECT');
$options=[];$metas=[];$posts=[];$next=1;
function add_action(...$x){}function remove_action(...$x){}function wp_next_scheduled($x){return true;}function wp_schedule_event(...$x){}
function get_option($k,$d=false){global$options;return$options[$k]??$d;}function update_option($k,$v,...$x){global$options;$options[$k]=$v;}
function get_posts($args){global$posts;return array_values(array_filter($posts,fn($p)=>$p->post_status==='publish'));}
function get_permalink($p){global$metas;return'https://stateart.pk'.($metas[$p->ID]['_stateart_editor_path']??'/');}
function wp_parse_url($u,$p){return parse_url($u,$p);}function update_post_meta($id,$k,$v){global$metas;$metas[$id][$k]=$v;}
function get_post_meta($id,$k,...$x){global$metas;return$metas[$id][$k]??'';}
function get_page_by_path($path,...$x){global$posts,$metas;foreach($posts as$p)if(($metas[$p->ID]['_stateart_editor_path']??'')==='/'.$path.'/')return$p;return null;}
function wp_insert_post($a,...$x){global$posts,$next,$metas;$id=$next++;$posts[$id]=(object)($a+['ID'=>$id,'post_password'=>'']);$metas[$id]=$a['meta_input'];return$id;}
function is_wp_error($x){return false;}function stateart_cases(){return['kfc'=>['name'=>'KFC'],'toppy'=>['name'=>'Toppy']];}
require dirname(__DIR__).'/inc/editor-sync.php';
function check($v,$m){if(!$v)throw new Exception($m);}
$first=stateart_editor_sync(true);check($first['created']===4,'Register index, calculator and 2 cases');
$registry=get_option('stateart_editor_pages');check(isset($registry['/calculator/']),'Calculator registered');
check($posts[$registry['/case-studies/kfc/']]->post_parent===$registry['/case-studies/'],'Case hierarchy correct');
check(get_post_meta($registry['/case-studies/kfc/'],'_stateart_editor_virtual')===1,'Virtual sitemap marker');
$again=stateart_editor_sync(true);check($again['created']===0,'Idempotent');
$id=$registry['/case-studies/toppy/'];$posts[$id]->post_status='draft';$again=stateart_editor_sync(true);check($posts[$id]->post_status==='draft','Does not republish drafts');
unset($posts[$id]);update_option('stateart_editor_deleted_'.md5('/case-studies/toppy/'),1);stateart_editor_sync(true);check(!isset($posts[$id]),'Does not resurrect deletions');
echo "PASS: route registry, calculator, hierarchy, virtual sitemap marker, idempotence, drafts and deletions\n";
