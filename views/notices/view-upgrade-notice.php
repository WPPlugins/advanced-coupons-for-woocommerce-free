<?php if ( !defined( 'ABSPATH' ) ) exit; // Exit if accessed directly ?>

<div class="<?php echo $notice_class; ?> acfw-admin-notice acfwf-upgrade-premium notice-success is-dismissable" data-notice="upgrade">
    <p><img src="<?php echo $acfw_logo; ?>"></p>
    <p><?php _e( 'We hope you’ve been enjoying the free version of Advanced Coupons. Did you know there is a Premium add-on?' , 'advanced-coupons-for-woocommerce-free' ); ?></p>
    <p><?php _e( 'It adds even more advanced features to your coupon so you can market your store better.' , 'advanced-coupons-for-woocommerce-free' ); ?>
    <p class="action-wrap">
        <a class="acfw-upgrade-button" href="https://advancedcouponsplugin.com/pricing/?utm_source=acfwf&utm_medium=upsell&utm_campaign=adminnotice" target="_blank">
            <?php _e( 'Click here to see pricing & features  &rarr;' , 'advanced-coupons-for-woocommerce-free' ); ?>
        </a>
    </p>
    <button type="button" class="notice-dismiss"><span class="screen-reader-text"><?php _e( 'Dismiss this notice.' , 'advanced-coupons-for-woocommerce-free' ); ?></span></button>
</div>