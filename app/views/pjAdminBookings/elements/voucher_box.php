<?php
// Voucher input of the enquiry (Add / Update). $enq_voucher_code is the voucher that is currently applied.
$enq_voucher_code = isset($enq_voucher_code) ? $enq_voucher_code : '';
?>
<div id="enqVoucherBox" class="m-b-md">
	<label class="control-label" for="enq_voucher_input"><?php __('lblBookingVoucher');?></label>
	<div class="input-group">
		<input type="text" id="enq_voucher_input" class="form-control" maxlength="50" autocomplete="off" placeholder="<?php __('lblEnqVoucherPlaceholder', false, true);?>" value="<?php echo pjSanitize::html($enq_voucher_code);?>"<?php echo $enq_voucher_code !== '' ? ' readonly="readonly"' : NULL;?> />
		<span class="input-group-btn">
			<button type="button" class="btn btn-primary" id="enq_voucher_apply"<?php echo $enq_voucher_code !== '' ? ' style="display:none"' : NULL;?>><?php __('lblEnqVoucherApply');?></button>
			<button type="button" class="btn btn-default" id="enq_voucher_remove"<?php echo $enq_voucher_code === '' ? ' style="display:none"' : NULL;?>><?php __('lblEnqVoucherRemove');?></button>
		</span>
	</div>
	<div id="enq_voucher_msg" class="m-t-xs" style="display:none"></div>
</div>
