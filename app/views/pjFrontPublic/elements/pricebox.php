<?php
/* Default themes: voucher box + price breakdown (re-rendered after a voucher is applied / removed) */
include dirname(__FILE__) . '/voucher.php';
$pb = $tpl['summary'];
?>
<div class="pjSbs-subtotal">
	<p>
		<span><?php __('front_subtotal');?>:</span>
		<span><?php echo pjCurrency::formatPrice($pb['sub_total']);?></span>
	</p>
	<?php if ($pb['discount'] > 0) { ?>
	<p class="pjSbsDiscountRow">
		<span><?php __('front_voucher_discount');?> (<?php echo pjSanitize::html($pb['voucher_code']);?>):</span>
		<span>-<?php echo pjCurrency::formatPrice($pb['discount']);?></span>
	</p>
	<p>
		<span><?php __('front_amount_after_discount');?>:</span>
		<span><?php echo pjCurrency::formatPrice($pb['subtotal_after']);?></span>
	</p>
	<?php } ?>
	<p>
		<span><?php __('front_tax');?>:</span>
		<span><?php echo pjCurrency::formatPrice($pb['tax']);?></span>
	</p>
	<p>
		<span><?php __('front_total');?>:</span>
		<span><?php echo pjCurrency::formatPrice($pb['total']);?></span>
	</p>
	<p>
		<span><?php __('front_deposit_required');?>:</span>
		<span><?php echo pjCurrency::formatPrice($pb['deposit']);?></span>
	</p>
</div><!-- /.pjSbs-subtotal -->
