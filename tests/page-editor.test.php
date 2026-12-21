<?php
define('ABSPATH',__DIR__);
function add_action(...$args){}function add_filter(...$args){}
function esc_html($s){return htmlspecialchars($s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function esc_attr($s){return esc_html($s);}function esc_url_raw($s,$protocols=[]){return $s;}
function sanitize_textarea_field($s){return strip_tags($s);}
require $argv[1].'/inc/page-editor.php';
function check($condition,$message){if(!$condition)throw new Exception($message);}
$html='<main id="main"><section class="same"><h1>Hello <span>Stateart</span></h1><p> A &amp; B </p><p>اردو عبارت</p><p><b>Design idea</b> The story.</p><a title="1 > 0" href="/services/printing/">Print</a><img src="/old.webp" srcset="/old-2.webp 2x" width="100" alt="Project"><style>.same{color:red}</style><script>const secret="uneditable";</script><form><label>Name<input name="name"></label></form><details lang="ur"><summary>اردو میں پڑھیں</summary><p>تیاری کے مراحل</p></details></section></main>';
$fields=stateart_editor_fields($html);
check(stateart_editor_replace($html,$fields,[])===$html,'Unedited markup must be byte-identical');
$find=function($default)use($fields){foreach($fields as $field)if($field['default']===$default)return $field;throw new Exception('Field missing '.$default);};
check(count(array_filter($fields,fn($f)=>str_contains($f['default'],'uneditable')))===0,'Scripts cannot be edited');
check(count(array_filter($fields,fn($f)=>$f['default']==='Name'))===0,'Form controls cannot be edited');
$text=$find('A & B');$urdu=$find('اردو عبارت');$image=$find('/old.webp');$link=$find('/services/printing/');
$out=stateart_editor_replace($html,$fields,[$text['id']=>'<script>alert(1)</script> & safe',$urdu['id']=>'نیا متن',$image['id']=>'/new.webp',$link['id']=>'javascript:alert(1)']);
check(str_contains($out,'&lt;script&gt;alert(1)&lt;/script&gt; &amp; safe'),'Text must be escaped');
check(str_contains($out,'نیا متن'),'Urdu remains editable');
check(str_contains($out,'src="/new.webp" srcset="" width="100"'),'Changed artwork must not leave a stale srcset');
check(str_contains($out,'href="/services/printing/"'),'Unsafe URL must not replace the link');
check(str_contains($out,'<style>.same{color:red}</style>'),'CSS must remain byte-identical');
check(str_contains($out,'<script>const secret="uneditable";</script>'),'Scripts must remain byte-identical');
check(str_contains($out,'class="same"'),'Classes must remain unchanged');
check(stateart_editor_replace($html,$fields,[$text['id']=>$text['default']])===$html,'Reset preserves original entities and whitespace');
check(stateart_editor_safe_url('//evil.test/x')===null,'Protocol-relative URL disallowed');
check(stateart_editor_safe_url('data:text/html,test')===null,'Data URL disallowed');
check(stateart_editor_safe_url('https://stateart.pk/a')!==null,'HTTPS URL allowed');
check(stateart_editor_safe_url('#quote')!==null,'Page anchors allowed');
check(stateart_editor_clean_values(['fake'=>'bad','seo_title'=>'A title'])===['seo_title'=>'A title'],'Unknown field IDs removed');
$repeated='<main><p>Same</p><p>Same</p><a href="/a/">Same</a></main>';
$repeated_fields=stateart_editor_fields($repeated);
$ids=array_column($repeated_fields,'id');
check(count($ids)===count(array_unique($ids)),'Repeated siblings must have unique field IDs');
$quote_fields=stateart_editor_fields('<main><img src="/old.webp" alt="Original"></main>');
foreach($quote_fields as $f)if($f['default']==='Original')$alt_field=$f;
$quote_output=stateart_editor_replace('<main><img src="/old.webp" alt="Original"></main>',$quote_fields,[$alt_field['id']=>'" onerror="bad']);
check(str_contains($quote_output,'alt="&quot; onerror=&quot;bad"'),'Attribute values cannot escape quotes');
echo "PASS: byte-identical default/reset, escaped edits, Unicode, image srcset, URL validation, protected scripts/forms/classes, and field whitelist\n";
