<?php if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}?>

<div id="acfw-store-credits-redeem-form" class="<?php echo $classes; ?>">
    <p><?php _e('Enter the amount of store credits you want to apply as discount for this order.', 'advanced-coupons-for-woocommerce-free');?></p>
    <input type="text" class="input-text wc_input_price" value="<?php echo isset($value) ? $value : ""; ?>" placeholder="<?php _e('Enter amount', 'advanced-coupons-for-woocommerce-free');?>" />
    <button type="button" class="button alt"><?php _e('Apply', 'advanced-coupons-for-woocommerce-free');?></button>
</div>
