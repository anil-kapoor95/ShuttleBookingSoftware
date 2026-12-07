<?php
/* Voucher box (all themes). Needs $tpl['summary'], $tpl['voucher_notice'], $tpl['voucher_active'], $index */
$v_sum = $tpl['summary'];
$v_applied = isset($v_sum['voucher_status']) && $v_sum['voucher_status'] == 'OK';
if (!empty($tpl['voucher_active']) || $v_applied)
{
	?>
	<div class="pjSbsVoucher<?php echo $v_applied ? ' pjSbsVoucher-applied' : '';?>" id="pjSbsVoucher_<?php echo (int) $index;?>" data-unapplied="<?php echo pjSanitize::html(__('front_voucher_err_unapplied', true));?>">
		<div class="pjSbsVoucherTitle"><?php __('front_voucher_title');?></div>
		<?php
		if ($v_applied)
		{
			?>
			<div class="pjSbsVoucherRow">
				<div class="pjSbsVoucherChip"><span class="pjSbsVoucherCodeText"><?php echo pjSanitize::html($v_sum['voucher_code']);?></span></div>
				<button type="button" class="btn btn-secondary pjSbsVoucherRemove"><?php __('front_voucher_remove');?></button>
			</div>
			<p class="pjSbsVoucherMsg pjSbsVoucherMsg-ok"><?php echo pjSanitize::html(str_replace('%s', pjCurrency::formatPrice($v_sum['discount']), __('front_voucher_saved', true)));?></p>
			<?php
		} else {
			?>
			<div class="pjSbsVoucherRow">
				<input type="text" name="voucher_code" class="form-control pjSbsVoucherInput" maxlength="50" autocomplete="off" autocapitalize="characters" spellcheck="false" placeholder="<?php echo pjSanitize::html(__('front_voucher_placeholder', true));?>" aria-label="<?php echo pjSanitize::html(__('front_voucher_label', true));?>" />
				<button type="button" class="btn btn-primary pjSbsVoucherApply"><?php __('front_voucher_apply');?></button>
			</div>
			<p class="pjSbsVoucherMsg<?php echo !empty($tpl['voucher_notice']) ? ' pjSbsVoucherMsg-err' : '';?>" role="alert"><?php echo !empty($tpl['voucher_notice']) ? pjSanitize::html($tpl['voucher_notice']) : '';?></p>
			<?php
		}
		?>
	</div>
	<?php
}
