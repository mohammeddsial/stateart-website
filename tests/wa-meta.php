<?php
// No network or WordPress database. Exercise the signed Meta webhook and both replies.
if ( 'cli' !== PHP_SAPI || defined( 'ABSPATH' ) ) exit;
const ABSPATH = __DIR__, HOUR_IN_SECONDS = 3600, DAY_IN_SECONDS = 86400;
const STATEART_WA_PHONE_ID = '12345678', STATEART_WA_TOKEN = 'fixture', STATEART_WA_APP_SECRET = 'fixture';
const STATEART_YCLOUD_API_KEY = 'legacy', STATEART_YCLOUD_SIGNING_SECRET = 'legacy', STATEART_YCLOUD_WABA_ID = '1234';
$cache = $sent = [];
$display = '+92 311 7778601';
function add_action(...$args){}
function add_filter(...$args){}
function wp_salt(){return 'fixture';}
function home_url($p){return 'https://example.invalid'.$p;}
function wp_schedule_single_event(...$args){}
function wp_json_encode($v){return json_encode($v);}
function add_option($key,$value,...$args){global $cache;if(isset($cache[$key]))return false;return $cache[$key]=true;}
function get_transient($k){return $GLOBALS['cache'][$k]??false;}
function set_transient($k,$v,$ttl){$GLOBALS['cache'][$k]=$v;return true;}
function is_wp_error($r){return false;}
function wp_remote_retrieve_response_code($r){return 200;}
function wp_remote_retrieve_body($r){return json_encode($r);}
function verify_meta($v){if(!$v)throw new RuntimeException('Meta routing assertion failed');}
function wp_remote_get($url,$args){
 verify_meta($url==='https://graph.facebook.com/v27.0/12345678?fields=display_phone_number');
 return ['id'=>STATEART_WA_PHONE_ID,'display_phone_number'=>$GLOBALS['display']];
}
function wp_remote_post($url,$args){
 verify_meta($url==='https://graph.facebook.com/v27.0/12345678/messages');
 $GLOBALS['sent'][]=json_decode($args['body'],true);
 return ['messages'=>[['id'=>'fixture']]];
}
class WP_REST_Response {public function __construct(public $data,public $status){}}
class MetaMenuRequest {
 public function __construct(public $text,public $valid=true){}
 function get_method(){return 'POST';}
 function get_body(){
  $v=['metadata'=>['phone_number_id'=>STATEART_WA_PHONE_ID,'display_phone_number'=>$GLOBALS['display']],
      'messages'=>[['from'=>'12025550111','id'=>$this->text,'timestamp'=>time(),'text'=>['body'=>$this->text]]]];
  return json_encode(['object'=>'whatsapp_business_account','entry'=>[['changes'=>[['field'=>'messages','value'=>$v]]]]]);
 }
 function get_header($name){return $this->valid?'sha256='.hash_hmac('sha256',$this->get_body(),STATEART_WA_APP_SECRET):'';}
}
require dirname(__DIR__).'/inc/whatsapp.php';
verify_meta(!stateart_ycloud_ready() && !stateart_wa_meta_sender_verified());
verify_meta(!stateart_wa_send('12025550111',[]) && !stateart_wa_allowed_contact('923286132802'));
stateart_wa_webhook(new MetaMenuRequest('Hi'));
verify_meta(!$sent);
$display='+92 328 6132802';
verify_meta(stateart_wa_webhook(new MetaMenuRequest('Hi',false))->status===403);
foreach(['Hi'=>'Architectural Models','سلام'=>'آرکیٹیکچرل ماڈلز'] as $text=>$label){
 $event=new MetaMenuRequest($text);
 verify_meta(stateart_wa_webhook($event)->status===200);
 stateart_wa_webhook($event);
 $msg=end($sent);
 verify_meta($msg['to']==='12025550111' && $msg['interactive']['action']['sections'][0]['rows'][1]['title']===$label);
}
verify_meta(count($sent)===2);
echo "PASS direct Meta sender, signed webhook, duplicate events, bilingual menus and no legacy fallback.\n";
