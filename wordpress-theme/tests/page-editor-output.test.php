<?php
define('ABSPATH',__DIR__);
function add_action(...$args){} function add_filter(...$args){}
function esc_html($s){return htmlspecialchars($s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}function esc_attr($s){return esc_html($s);}function esc_url_raw($s,$p=[]){return $s;}function sanitize_textarea_field($s){return strip_tags($s);}function wp_json_encode($s,$f=0){return json_encode($s,$f);}
$meta=[];function get_post_meta($id,$key,$single=true){global $meta;return $meta[$key]??'';}function update_post_meta($id,$key,$v){global $meta;$meta[$key]=$v;}
require __DIR__.'/../inc/page-editor.php';
function ok($x,$m){if(!$x)throw new Exception($m);}
$graph=['@graph'=>[['@type'=>'WebPage','name'=>'Old','description'=>'Old desc'],['@type'=>'Organization','name'=>'Stateart'],['@type'=>'FAQPage','mainEntity'=>[]]]];
$html='<html><head><title>Old</title><meta name="description" content="Old desc"><script type="application/ld+json">'.json_encode($graph).'</script></head><body><header>Protected</header><main><section class="faq"><details><summary>Question?</summary><p>Old answer</p></details></section></main><footer>Protected footer</footer></body></html>';
ok(stateart_editor_output($html,1)===$html,'Default whole output changed');
$fields=stateart_editor_fields('<main><section class="faq"><details><summary>Question?</summary><p>Old answer</p></details></section></main>');
foreach($fields as $f)if($f['default']==='Old answer')$meta['_stateart_editor_values']=[$f['id']=>'New answer','seo_title'=>'New SEO','seo_description'=>'New description'];
$out=stateart_editor_output($html,1);ok(str_contains($out,'<title>New SEO</title>'),'SEO title');ok(str_contains($out,'content="New description"'),'Meta desc');ok(str_contains($out,'<p>New answer</p>'),'Visible answer');ok(str_contains($out,'<header>Protected</header>'),'Header changed');ok(str_contains($out,'<footer>Protected footer</footer>'),'Footer changed');
preg_match('~application/ld\+json">(.*?)</script>~s',$out,$m);$data=json_decode($m[1],true);ok($data['@graph'][0]['name']==='New SEO','JSON-LD name');ok($data['@graph'][1]['name']==='Stateart','Business changed');ok($data['@graph'][2]['mainEntity'][0]['acceptedAnswer']['text']==='New answer','FAQ schema');
$meta['_stateart_editor_values']=[];ok(stateart_editor_output($html,1,'body')===$html,'Calculator default output changed');
echo "PASS: output default byte identity, edits, SEO/meta/FAQ schema, protected header/footer, calculator body scope\n";
