<?php if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}?>

<tr class="acfw-store-credits-balance-row">
    <th><?php _e('Discount (Store Credit)', 'advanced-coupons-for-woocommerce-free');?></th>
    <td>
        <span class="balance-value">
            <strong><?php echo wc_price($amount); ?></strong>
        </span>
        <a id="acfw-apply-store-credits-discount" href="javascript:void(0)">
            <?php _e('Change', 'advanced-coupons-for-woocommerce-free');?>
        </a>

        <?php echo $redeem_form; ?>
    </td>
</tr>

