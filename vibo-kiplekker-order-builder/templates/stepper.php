<?php defined('ABSPATH') || exit;
if (!WC()->session || !WC()->cart || !WC()->session->get('vibo_ob_token')) { echo '<p>Open de bestelpagina rechtstreeks.</p>'; return; }
$stage=vibo_ob_stage(); $cart=WC()->cart; $session=WC()->session;
$form=static function($action){ ?>
<form method="post" action="<?= esc_url(get_permalink(get_queried_object_id())) ?>">
<?php wp_nonce_field('vibo_ob_action','vibo_ob_nonce'); ?>
<input type="hidden" name="vibo_ob_token" value="<?= esc_attr(WC()->session->get('vibo_ob_token')) ?>">
<input type="hidden" name="vibo_action" value="<?= esc_attr($action) ?>">
<?php };
$button=static function($action,$label) use ($form){ $form($action); ?><button type="submit"><?= esc_html($label) ?></button></form><?php };
$items=static function() use ($cart,$form){ ?>
<?php if ($cart->is_empty()): ?><p>Je winkelmandje is leeg.</p><?php endif; ?>
<?php foreach($cart->get_cart() as $key=>$item): ?>
<div class="vibo-ob__line"><div><strong><?= esc_html($item['quantity'].' × '.$item['data']->get_name()) ?></strong><div><?= wp_kses_post(wc_get_formatted_cart_item_data($item)) ?></div><?= wp_kses_post($cart->get_product_subtotal($item['data'],$item['quantity'])) ?></div>
<div class="vibo-ob__actions"><?php $form('decrement'); ?><input type="hidden" name="cart_key" value="<?= esc_attr($key) ?>"><button type="submit" aria-label="Verwijder één exemplaar">−1</button></form><?php $form('remove'); ?><input type="hidden" name="cart_key" value="<?= esc_attr($key) ?>"><button type="submit">Verwijder</button></form></div></div>
<?php endforeach; ?>
<?php };
?>
<div class="vibo-ob" data-vibo-stepper data-stage="<?= esc_attr($stage) ?>">
<p class="vibo-ob__eyebrow">VIBO Kiplekker</p><h2>Stel je bestelling samen</h2>
<div class="vibo-ob__status"><span class="vibo-ob__cart-count"><?= esc_html($cart->get_cart_contents_count()) ?> artikelen in je winkelmandje</span><strong><?= wp_kses_post($cart->get_total()) ?></strong></div>
<?php $progress=['menus'=>1,'sauce'=>2,'overview'=>2,'desserts'=>3,'summary'=>4]; $current=$progress[$stage]??1; ?>
<ol class="vibo-ob__steps" aria-label="Bestelvoortgang"><?php foreach(['Menu','Saus','Desserts','Overzicht'] as $i=>$label): ?><li class="<?= $i+1 <= $current ? 'is-reached' : '' ?>" <?= $i+1===$current?'aria-current="step"':'' ?>><span><?= $i+1 ?></span><?= esc_html($label) ?></li><?php endforeach; ?></ol>
<div class="vibo-ob__feedback" role="status" aria-live="polite"></div>
<?php wc_print_notices(); ?>
<?php if ($stage==='menus'): ?>
<h3>Kies je menu</h3><div class="vibo-ob__options">
<?php foreach(vibo_ob_products('menus','variable') as $p): if (!vibo_ob_variations($p)) continue; ?>
<div class="vibo-ob__option"><?= wp_kses_post($p->get_image('woocommerce_thumbnail')) ?><strong><?= esc_html($p->get_name()) ?></strong><div><?= wp_kses_post($p->get_short_description()) ?></div><?= wp_kses_post($p->get_price_html()) ?><?php $form('select_menu'); ?><input type="hidden" name="product_id" value="<?= esc_attr($p->get_id()) ?>"><button type="submit">Kies menu</button></form></div>
<?php endforeach; ?></div><div class="vibo-ob__actions"><?php $button('desserts','Verder naar desserts'); if (!$cart->is_empty()) $button('overview','Mijn bestelling'); ?></div>
<?php elseif ($stage==='sauce'): $p=wc_get_product(absint($session->get('vibo_ob_menu'))); $vars=vibo_ob_variations($p); ?>
<h3>Kies je saus</h3><?php if ($vars): ?><p><?= esc_html($p->get_name()) ?></p><?php $form('add_menu'); ?><div class="vibo-ob__options">
<?php foreach($vars as $id=>$v): $term=get_term_by('slug',$v->get_variation_attributes()['attribute_pa_saus'],'pa_saus'); ?><label class="vibo-ob__option"><input required type="radio" name="variation_id" value="<?= esc_attr($id) ?>"><?= esc_html($term ? $term->name : $v->get_variation_attributes()['attribute_pa_saus']) ?> <?= wp_kses_post($v->get_price_html()) ?></label><?php endforeach; ?></div><button type="submit">Menu toevoegen</button></form><?php else: ?><p>Dit menu is niet meer beschikbaar.</p><?php endif; $button('menus','Vorige'); ?>
<?php elseif ($stage==='overview'): ?>
<h3>Jouw bestelling</h3><?php $items(); ?><div class="vibo-ob__actions"><?php $button('menus','Nog een menu toevoegen'); $button('desserts','Verder naar desserts'); ?></div>
<?php elseif ($stage==='desserts'): ?>
<h3>Nog zin in iets zoets?</h3><p>Voeg eventueel desserts toe. Je kunt ook zonder menu bestellen.</p><div class="vibo-ob__options">
<?php foreach(vibo_ob_products('desserts','simple') as $p): ?><div class="vibo-ob__option"><?= wp_kses_post($p->get_image('woocommerce_thumbnail')) ?><strong><?= esc_html($p->get_name()) ?></strong><?= wp_kses_post($p->get_price_html()) ?><?php $form('add_dessert'); ?><input type="hidden" name="product_id" value="<?= esc_attr($p->get_id()) ?>"><label>Aantal <input type="number" name="quantity" min="1" max="20" value="1" required></label><button type="submit">Toevoegen</button></form></div><?php endforeach; ?></div><?php $items(); ?><div class="vibo-ob__actions"><?php $button('menus','Menu toevoegen'); $button('summary','Verder naar overzicht'); ?></div>
<?php elseif ($stage==='summary'): ?>
<h3>Besteloverzicht</h3><?php $items(); ?><div class="vibo-ob__line"><strong>Totaal</strong><strong><?= wp_kses_post($cart->get_total()) ?></strong></div><p>Eventuele wijzigingen door belastingen, kortingen of verzendkosten worden bij het afrekenen verwerkt.</p><div class="vibo-ob__actions"><?php $button('menus','Menu toevoegen'); $button('desserts','Desserts aanpassen'); if (!$cart->is_empty()) $button('checkout','Afrekenen'); ?></div>
<?php else: $button('menus','Verder bestellen'); endif; ?>
</div>
