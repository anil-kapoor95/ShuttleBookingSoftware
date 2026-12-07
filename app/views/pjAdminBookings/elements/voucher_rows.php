<?php
// Voucher discount rows of the price panel. $enq_sub_total / $enq_discount are the saved amounts (0 for a new enquiry).
$enq_sub_total = isset($enq_sub_total) ? (float) $enq_sub_total : 0;
$enq_discount = isset($enq_discount) ? (float) $enq_discount : 0;
?>
<p class="lead m-b-md" id="enq_discount_row"<?php echo $enq_discount > 0 ? NULL : ' style="display:none"';?>>
	<?php __('lblBookingDiscount');?>: <span id="discount_label" class="pull-right">-<?php echo pjCurrency::formatPrice($enq_discount);?></span>
</p>
<p class="lead m-b-md" id="enq_after_row"<?php echo $enq_discount > 0 ? NULL : ' style="display:none"';?>>
	<?php __('lblEnqAfterDiscount');?>: <span id="after_label" class="pull-right"><?php echo pjCurrency::formatPrice(max(0, $enq_sub_total - $enq_discount));?></span>
</p>
