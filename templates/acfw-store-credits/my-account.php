<?php if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

do_action('acfw_store_credits_my_account_before', $user_balance);?>

<div id="acfw-store-credits-my-account">

    <p><?php _e('Store credit can be used to purchase items on this store.', 'advanced-coupons-for-woocommerce-free');?></p>

    <p><?php echo str_replace('{user_balance}', '<strong>' . wc_price($user_balance) . '</strong>', __('You currently have a store credit balance of {user_balance}.', 'advanced-coupons-for-woocommerce-free')); ?></p>

    <p>
        <a class="button alt" href="<?php echo get_permalink(wc_get_page_id('shop')); ?>">
            <?php _e('Continue Shopping →', 'advanced-coupons-for-woocommerce-free');?>
        </a>
    </p>

    <?php do_action('acfw_store_credits_my_account', $user_balance);?>

</div>

<?php do_action('acfw_store_credits_my_account_after', $user_balance);?>