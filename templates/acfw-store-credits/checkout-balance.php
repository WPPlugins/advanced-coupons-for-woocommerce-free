<?php if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}?>

<tr class="acfw-store-credits-balance-row">
    <th><?php _e('Store Credit Balance', 'advanced-coupons-for-woocommerce-free');?></th>
    <td>
        <span class="balance-value">
            <?php echo sprintf(__('<strong>%s</strong> available', 'advanced-coupons-for-woocommerce-free'), wc_price($user_balance)); ?>
        </span>
        <a id="acfw-apply-store-credits-discount" href="javascript:void(0)">
            <?php _e('Apply?', 'advanced-coupons-for-woocommerce-free');?>
        </a>

        <?php echo $redeem_form; ?>
    </td>
</tr>

