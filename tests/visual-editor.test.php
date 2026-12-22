<?php
define( 'ABSPATH', __DIR__ );
$filters = array();
function add_action(...$args){}
function add_filter($name,$callback,...$args){global $filters;$filters[$name]=$callback;}
function sanitize_textarea_field($s){return strip_tags($s);}
function esc_html($s){return htmlspecialchars($s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function esc_attr($s){return esc_html($s);}
function esc_url_raw($url,$protocols=[]){return $url;}
function wp_slash($s){return addslashes($s);}
function get_post_field($name,$id){return 3===$id?'<!-- wp:paragraph --><p>Client\'s original copy</p><!-- /wp:paragraph -->':'';}
function current_user_can(...$args){return true;}
require dirname(__DIR__).'/inc/page-editor.php';
require dirname(__DIR__).'/inc/visual-editor/editor.php';
function verify_sa($ok,$label){if(!$ok)throw new RuntimeException($label);}
$source='<main><section><p>Hero &amp; text</p><picture><source srcset="small.webp"><img src="large.webp" alt="image" srcset="large.webp 1x"></picture><video poster="a.webp" data-mobile-poster="b.webp"><source src="a.mp4"></video><details><summary>FAQs</summary><p>Answer</p></details><button onclick="doIt()">Edit</button><script>window.bad=true</script><form><input type="hidden" value="secret"></form></section></main>';
$fields=stateart_editor_fields($source);
$model=sa_visual_model($source);
verify_sa(substr_count($model['markup'],'data-run=')===4,'text and answers');
verify_sa(substr_count($model['markup'],'data-image=')===1 && substr_count($model['markup'],'data-poster=')===1,'one image and one poster');
verify_sa(!preg_match('~onclick|<script|secret~i',$model['markup']),'inert canvas');
verify_sa(stateart_editor_replace($source,$fields,[])===$source,'default render changed');
$images=array_column($fields,'id','default');
$values=stateart_editor_clean_values([$images['large.webp']=>'/replacement.webp','media_'.$images['large.webp']=>'88',$images['a.webp']=>'/new.webp']);
$updated=stateart_editor_replace($source,$fields,$values);
verify_sa(substr_count($updated,'/replacement.webp')===2 && substr_count($updated,'/new.webp')===2,'mobile and desktop replacement');
verify_sa(count($values)===3 && str_contains($updated,'a.mp4'),'preserve source and media ID');
$guard=$filters['wp_insert_post_data'];
$data=['post_type'=>'page','post_content'=>'<!-- wp:stateart/visual-section {"part":0} /-->'];
verify_sa(stripslashes($guard($data,['ID'=>3])['post_content'])===get_post_field('post_content',3),'native content protection');
$data['post_content']='Unrelated Gutenberg content';
verify_sa($guard($data,['ID'=>3])===$data,'native editing');
echo "PASS visual model, responsive replacement, inert markup, saved content protection\n";
