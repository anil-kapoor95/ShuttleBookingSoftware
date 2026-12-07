<?php
/* Theme 11: "Your transfer" side panel, shared by the checkout and confirm steps */
$t11_pick_ts = strtotime(pjDateTime::formatDate($SEARCH['booking_date'], $tpl['option_arr']['o_date_format']) . ' ' . $STORE['time']);
$t11_pick_text = date($tpl['option_arr']['o_date_format'] . ', ' . $tpl['option_arr']['o_time_format'], $t11_pick_ts);
$t11_from = pjSanitize::html($tpl['from_location']['title']);
$t11_to = pjSanitize::html($tpl['to_location']['title']);
$t11_out_a = $traveling == 'from' ? $t11_from : $t11_to;
$t11_out_b = $traveling == 'from' ? $t11_to : $t11_from;
$t11_s = $tpl['summary'];
?>
<div class="pjSbs11-panel">
	<div class="pjSbs11-pan-head">
		<div class="pjSbs11-pan-title"><?php __('front_your_transfer');?></div>
		<div class="pjSbs11-route">
			<div class="pjSbs11-stop pjSbs11-stop-a"><span><?php __('front_pickup');?></span><strong><?php echo $t11_out_a;?></strong></div>
			<div class="pjSbs11-stop pjSbs11-stop-b"><span><?php __('front_dropoff');?></span><strong><?php echo $t11_out_b;?></strong></div>
		</div>
	</div>
	<div class="pjSbs11-pan-body">
		<ul class="pjSbs11-rows">
			<li><i class="pjSbs11-ico pjSbs11-ico-calendar"></i><span><?php __('front_date_time');?></span><strong><?php echo $t11_pick_text;?></strong></li>
			<li><i class="pjSbs11-ico pjSbs11-ico-user"></i><span><?php __('front_passengers');?></span><strong><?php echo (int) $SEARCH['passengers'];?></strong></li>
			<li><i class="pjSbs11-ico pjSbs11-ico-car"></i><span><?php __('front_vehicle');?></span><strong><?php echo pjSanitize::html($tpl['line_arr']['title']);?></strong></li>
			<?php if (!empty($t11_pay_rows)) { foreach ($t11_pay_rows as $r) { ?>
			<li><i class="pjSbs11-ico pjSbs11-ico-card"></i><span><?php echo $r[0];?></span><strong><?php echo $r[1];?></strong></li>
			<?php } } ?>
		</ul>
		<?php
		if (isset($SEARCH['has_return']))
		{
			$t11_ret_ts = strtotime(pjDateTime::formatDate($SEARCH['return_date'], $tpl['option_arr']['o_date_format']) . ' ' . $STORE['return_time']);
			$t11_ret_text = date($tpl['option_arr']['o_date_format'] . ', ' . $tpl['option_arr']['o_time_format'], $t11_ret_ts);
			?>
			<div class="pjSbs11-retlabel"><?php __('front_return_trip');?></div>
			<ul class="pjSbs11-rows">
				<li><i class="pjSbs11-ico pjSbs11-ico-pin"></i><span><?php __('front_pickup');?></span><strong><?php echo $t11_out_b;?></strong></li>
				<li><i class="pjSbs11-ico pjSbs11-ico-pin"></i><span><?php __('front_dropoff');?></span><strong><?php echo $t11_out_a;?></strong></li>
				<li><i class="pjSbs11-ico pjSbs11-ico-calendar"></i><span><?php __('front_date_time');?></span><strong><?php echo $t11_ret_text;?></strong></li>
				<li><i class="pjSbs11-ico pjSbs11-ico-car"></i><span><?php __('front_vehicle');?></span><strong><?php echo pjSanitize::html($tpl['return_line_arr']['title']);?></strong></li>
			</ul>
			<?php
		}
		?>
		<div class="pjSbs11-sub">
			<p><span><?php __('front_subtotal');?></span><strong><?php echo pjCurrency::formatPrice($t11_s['sub_total']);?></strong></p>
			<?php if ($t11_s['discount'] > 0) { ?>
			<p class="pjSbs11-disc"><span><?php __('front_voucher_discount');?> (<?php echo pjSanitize::html($t11_s['voucher_code']);?>)</span><strong>-<?php echo pjCurrency::formatPrice($t11_s['discount']);?></strong></p>
			<p><span><?php __('front_amount_after_discount');?></span><strong><?php echo pjCurrency::formatPrice($t11_s['subtotal_after']);?></strong></p>
			<?php } ?>
			<p><span><?php __('front_tax');?></span><strong><?php echo pjCurrency::formatPrice($t11_s['tax']);?></strong></p>
		</div>
		<div class="pjSbs11-total"><span><?php __('front_total');?></span><strong><?php echo pjCurrency::formatPrice($t11_s['total']);?></strong></div>
		<div class="pjSbs11-dep"><span><?php __('front_deposit_required');?></span><strong><?php echo pjCurrency::formatPrice($t11_s['deposit']);?></strong></div>
	</div>
</div>
