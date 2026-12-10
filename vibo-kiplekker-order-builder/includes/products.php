<?php
defined('ABSPATH') || exit;
function vibo_ob_allowed($p, $category, $type): bool {
    return $p instanceof WC_Product && $p->is_type($type) && $p->get_status() === 'publish' && $p->is_visible() && has_term($category, 'product_cat', $p->get_id()) && $p->is_purchasable() && $p->is_in_stock();
}
function vibo_ob_products($category, $type): array {
    return array_values(array_filter(wc_get_products(['status'=>'publish','type'=>$type,'category'=>[$category],'limit'=>-1,'orderby'=>'menu_order','order'=>'ASC']), static function($p) use ($category,$type) { return vibo_ob_allowed($p,$category,$type); }));
}
function vibo_ob_variations($p): array {
    if (!vibo_ob_allowed($p,'menus','variable')) return [];
    $result=[];
    foreach ($p->get_available_variations('objects') as $v) {
        $attrs=$v->get_variation_attributes();
        $slug=$attrs['attribute_pa_saus'] ?? '';
        if (count($attrs)!==1 || !in_array($slug,['appelmoes','dillesaus','champignonsaus','pepersaus'],true) || !$v->is_purchasable() || !$v->is_in_stock() || !$v->variation_is_active()) continue;
        $result[$v->get_id()]=$v;
    }
    return $result;
}
