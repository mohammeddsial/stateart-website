<?php
// Isolated PHP CLI fixtures. Never send a message, write a real brief or contact a network.
if ( 'cli' !== PHP_SAPI || defined( 'ABSPATH' ) ) exit;
const DAY_IN_SECONDS = 86400;
const ABSPATH = __DIR__, STATEART_YCLOUD_WABA_ID = '1234', STATEART_YCLOUD_SIGNING_SECRET = 'example', STATEART_YCLOUD_API_KEY = 'example';
$meta = $sends = $sessions = array();
$fail_write = false;
function add_action( ...$args ) {}
function add_filter( ...$args ) {}
function get_post_type( $id ) { return $id === 8 ? 'page' : 'sa_brief'; }
function get_post_meta( $id, $key, $single ) { global $meta; return $meta[$id][$key] ?? ''; }
function update_post_meta( $id, $key, $value ) { global $meta; $meta[$id][$key] = $value; return true; }
function add_post_meta( $id, $key, $value, $unique ) {
	global $fail_write;
	return !$fail_write && !get_post_meta( $id, $key, true ) && update_post_meta( $id, $key, $value );
}
function get_transient( $key ) { global $sessions; return $sessions[$key] ?? false; }
function set_transient( $key, $v, $t ) { global $sessions; $sessions[$key] = $v; }
function delete_transient( $key ) { global $sessions; unset($sessions[$key]); return true; }
function wp_json_encode( $v ) { return json_encode($v); }
function wp_remote_post( $url, $args ) {
	global $sends;
	$sends[] = json_decode($args['body'],true);
	return array('id'=>'fixture','status'=>'accepted');
}
function is_wp_error( $r ) { return false; }
function wp_remote_retrieve_response_code( $r ) { return 200; }
function wp_remote_retrieve_body( $r ) { return json_encode($r); }
class WP_REST_Response { public function __construct(public $data,public $status){} }
class CallbackFixture {
	public function __construct(public $msg,public $signed=true) {}
	function get_body(){return json_encode(['type'=>'whatsapp.message.updated','whatsappMessage'=>$this->msg]);}
	function get_header($key){
		$t=time();
		return $this->signed?'t='.$t.',s='.hash_hmac('sha256',$t.'.'.$this->get_body(),STATEART_YCLOUD_SIGNING_SECRET):'';
	}
}
function check_delivery($ok,$what){ if(!$ok)throw new RuntimeException($what); }
require dirname(__DIR__).'/inc/whatsapp.php';
$ref=str_repeat('b',32);
$sessions['sa_wa_ref_'.$ref]=['12025550111','mock',time()+300,true];
stateart_wa_receipt(7,$ref);
$tracking=$sends[0]['externalId'];
check_delivery(!str_contains($tracking,$ref)&&stateart_wa_receipt_status(7)==='accepted','initial acceptance');
function status_fixture($status,$replace=[],$signed=true){
	global $tracking;
	$msg=$replace+['status'=>$status,'externalId'=>$tracking,'from'=>'+923117778601','wabaId'=>'1234','id'=>'fixture'];
	return stateart_ycloud_webhook(new CallbackFixture($msg,$signed))->status;
}
check_delivery(status_fixture('read',[],false)===403,'invalid signature');
foreach([['externalId'=>''],['wabaId'=>'5678'],['from'=>'+12025550111'],['externalId'=>str_replace('-7-','-8-',$tracking)],['externalId'=>$tracking.'-wrong']] as $bad)status_fixture('read',$bad);
check_delivery(stateart_wa_receipt_status(7)==='accepted','mismatched events ignored');
$fail_write=true;
check_delivery(status_fixture('sent')===503,'request retry on failure');
$fail_write=false;
foreach(['sent','failed','delivered','read'] as $s){
	check_delivery(status_fixture($s)===200&&stateart_wa_receipt_status(7)===$s,$s);
}
$before=$meta;
foreach(['read','sent','failed','delivered','unknown'] as $s)status_fixture($s);
check_delivery($before===$meta&&stateart_wa_receipt_status(7)==='read','idempotence and ordering');
check_delivery(count($sends)===1,'no replies or resends');
echo "PASS: correlated signed receipt milestones, retries, conflicts, duplicates, mismatched accounts and no response loops.\n";
