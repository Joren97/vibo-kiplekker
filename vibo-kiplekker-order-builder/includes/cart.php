<?php
defined('ABSPATH') || exit;
function vibo_ob_read($key): string { return isset($_POST[$key]) && is_string($_POST[$key]) ? wp_unslash($_POST[$key]) : ''; }
function vibo_ob_stage(): string { $stage=(string) WC()->session->get('vibo_ob_stage','menus'); return $stage==='type'?'menus':$stage; }
function vibo_ob_set_stage($stage): void { WC()->session->set('vibo_ob_stage',$stage); }
function vibo_ob_add($id,$qty,$vid=0,$attrs=[]): void {
    if (!apply_filters('woocommerce_add_to_cart_validation',true,$id,$qty,$vid,$attrs) || !WC()->cart->add_to_cart($id,$qty,$vid,$attrs)) throw new RuntimeException('Toevoegen mislukt. Controleer de beschikbaarheid.');
}
add_action('template_redirect',static function(){
    if (!is_singular() || !has_shortcode((string)get_post_field('post_content',get_queried_object_id()),'vibo_order_builder')) return;
    if (!defined('DONOTCACHEPAGE')) define('DONOTCACHEPAGE',true);
    nocache_headers();
    if (!WC()->session || !WC()->cart) return;
    $s=WC()->session; $cart=WC()->cart;
    if (!$s->has_session()) $s->set_customer_session_cookie(true);
    if (!$s->get('vibo_ob_token')) $s->set('vibo_ob_token',wp_generate_password(40,false,false));
    if ($_SERVER['REQUEST_METHOD']!=='POST' || !isset($_POST['vibo_action'])) return;
    $url=get_permalink(get_queried_object_id());
    if (!wp_verify_nonce(vibo_ob_read('vibo_ob_nonce'),'vibo_ob_action') || !hash_equals((string)$s->get('vibo_ob_token'),vibo_ob_read('vibo_ob_token'))) { wc_add_notice('Je sessie is verlopen. Probeer opnieuw.','error'); wp_safe_redirect($url); exit; }
    // Rotate after every accepted form submission; stale forms cannot be replayed sequentially.
    $s->set('vibo_ob_token',wp_generate_password(40,false,false));
    $action=vibo_ob_read('vibo_action');
    try {
        switch($action){
            case 'menus': case 'desserts': case 'overview':
                vibo_ob_set_stage($action); break;
            case 'select_menu':
                $p=wc_get_product(absint(vibo_ob_read('product_id')));
                if (!vibo_ob_variations($p)) throw new RuntimeException('Dit menu is niet beschikbaar.');
                $s->set('vibo_ob_menu',$p->get_id()); vibo_ob_set_stage('sauce'); break;
            case 'add_menu':
                $p=wc_get_product(absint($s->get('vibo_ob_menu'))); $vars=vibo_ob_variations($p); $id=absint(vibo_ob_read('variation_id'));
                if (!isset($vars[$id])) throw new RuntimeException('Kies een beschikbare saus.');
                vibo_ob_add($p->get_id(),1,$id,$vars[$id]->get_variation_attributes()); vibo_ob_set_stage('overview'); break;
            case 'add_dessert':
                $p=wc_get_product(absint(vibo_ob_read('product_id'))); $qty=filter_var(vibo_ob_read('quantity'),FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>20]]);
                if (!$qty || !vibo_ob_allowed($p,'desserts','simple')) throw new RuntimeException('Kies een geldig dessert en aantal.');
                vibo_ob_add($p->get_id(),$qty); vibo_ob_set_stage('desserts'); break;
            case 'remove':
                $key=vibo_ob_read('cart_key'); $item=$cart->get_cart_item($key);
                if (!$item) throw new RuntimeException('Dit artikel zit niet meer in je winkelmandje.');
                $cart->remove_cart_item($key); break;
            case 'decrement':
                $key=vibo_ob_read('cart_key'); $item=$cart->get_cart_item($key);
                if (!$item) throw new RuntimeException('Dit artikel zit niet meer in je winkelmandje.');
                $cart->set_quantity($key,max(0,$item['quantity']-1)); break;
            case 'summary': vibo_ob_set_stage('summary'); break;
            case 'checkout':
                if ($cart->is_empty()) throw new RuntimeException('Je winkelmandje is leeg.');
                $cart->calculate_totals(); wp_safe_redirect(wc_get_checkout_url()); exit;
            default: throw new RuntimeException('Ongeldige actie.');
        }
        $cart->calculate_totals();
    } catch (Exception $e) { if (!wc_notice_count('error')) wc_add_notice($e instanceof RuntimeException ? $e->getMessage() : 'Er ging iets mis. Probeer opnieuw.','error'); }
    wp_safe_redirect($url); exit;
});
