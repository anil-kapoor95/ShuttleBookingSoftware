<?php
$b = $pickup_arr;
$statuses = __('booking_statuses', true, false);
$payment_methods = __('payment_methods', true, false);
$fmt = $tpl['option_arr']['o_date_format'] . ', ' . $tpl['option_arr']['o_time_format'];
$from = $b['traveling'] == 'from';
$loc = function ($loc, $addr) {
	return '<strong>' . pjSanitize::clean($loc) . '</strong>' . (!empty($addr) ? '<br/><span class="inv-muted">' . pjSanitize::clean($addr) . '</span>' : '');
};
$name = !empty($b['name']) ? $b['name'] : trim((!empty($b['c_fname']) ? $b['c_fname'] : '') . ' ' . (!empty($b['c_lname']) ? $b['c_lname'] : ''));
$sub = (float) $b['sub_total'];
$disc = (float) $b['discount'];
$tax = (float) $b['tax'];
$dep = (float) $b['deposit'];
if ($sub <= 0 && $disc <= 0) { $sub = (float) $b['total'] - $tax; }
$st = isset($b['status']) ? $b['status'] : '';
?>
<style>
.inv{color:#1f2937;font-size:13px;line-height:1.5}
.inv *{box-sizing:border-box}
.inv-head{display:flex;justify-content:space-between;align-items:flex-start;border-bottom:3px solid #111827;padding-bottom:14px;margin-bottom:22px}
.inv-title{font-size:28px;font-weight:700;letter-spacing:1px;text-transform:uppercase;margin:0;line-height:1.1}
.inv-meta{text-align:right;font-size:13px}
.inv-meta div{margin-bottom:2px}
.inv-badge{display:inline-block;padding:2px 12px;border-radius:12px;font-size:12px;font-weight:700;border:1px solid #111827;margin-top:6px}
.inv-st-confirmed{background:#dcfce7;border-color:#16a34a;color:#166534}
.inv-st-pending{background:#fef3c7;border-color:#d97706;color:#92400e}
.inv-st-cancelled{background:#fee2e2;border-color:#dc2626;color:#991b1b}
.inv-row{display:flex;gap:20px;margin-bottom:20px}
.inv-col{flex:1;border:1px solid #d1d5db;border-radius:6px;overflow:hidden}
.inv-col h4{margin:0;padding:7px 12px;background:#f3f4f6;font-size:12px;text-transform:uppercase;letter-spacing:.6px;border-bottom:1px solid #d1d5db}
.inv-body{padding:10px 12px}
.inv-kv{display:flex;padding:3px 0}
.inv-kv span:first-child{width:38%;color:#6b7280}
.inv-kv span:last-child{width:62%;font-weight:600}
.inv-muted{color:#6b7280;font-weight:400}
.inv-route{display:flex;gap:10px;padding:3px 0}
.inv-route>span:first-child{width:14%;color:#6b7280}
.inv-sum{width:55%;margin-left:45%;border-collapse:collapse;margin-top:6px}
.inv-sum td{padding:7px 12px;border-bottom:1px solid #e5e7eb}
.inv-sum td:last-child{text-align:right;white-space:nowrap}
.inv-sum .inv-disc td{color:#166534}
.inv-sum .inv-tot td{border-top:2px solid #111827;border-bottom:0;font-size:16px;font-weight:700;background:#f3f4f6}
.inv-code{display:inline-block;padding:0 8px;border:1px dashed #16a34a;border-radius:4px;font-weight:700;letter-spacing:1px;margin-left:6px}
@media print{.inv-col,.inv-sum{page-break-inside:avoid}}
</style>
<div class="inv">
	<div class="inv-head">
		<div>
			<h1 class="inv-title"><?php __('lblInvoice');?></h1>
			<span class="inv-badge inv-st-<?php echo pjSanitize::clean($st);?>"><?php echo isset($statuses[$st]) ? $statuses[$st] : '';?></span>
		</div>
		<div class="inv-meta">
			<div><strong><?php __('lblID');?>:</strong> <?php echo pjSanitize::clean($b['uuid']);?></div>
			<div><strong><?php __('lblInvoiceDate');?>:</strong> <?php echo !empty($b['created']) ? date($tpl['option_arr']['o_date_format'], strtotime($b['created'])) : '';?></div>
		</div>
	</div>

	<div class="inv-row">
		<div class="inv-col">
			<h4><?php __('lblClientDetails');?></h4>
			<div class="inv-body">
				<?php
				$rows = array(
					'lblName' => $name, 'lblBookingEmail' => @$b['email'], 'lblBookingPhone' => @$b['phone'], 'lblBookingCompany' => @$b['company'],
					'lblBookingAddress' => @$b['address'], 'lblBookingCity' => @$b['city'], 'lblBookingState' => @$b['state'],
					'lblBookingZip' => @$b['zip'], 'lblBookingCountry' => @$b['country']
				);
				foreach ($rows as $lbl => $val)
				{
					if (!empty($val)) { ?><div class="inv-kv"><span><?php __($lbl);?></span><span><?php echo pjSanitize::clean($val);?></span></div><?php }
				}
				if (!empty($b['c_notes'])) { ?><div class="inv-kv"><span><?php __('lblBookingNotes');?></span><span><?php echo nl2br(pjSanitize::clean($b['c_notes']));?></span></div><?php }
				?>
			</div>
		</div>
		<div class="inv-col">
			<h4><?php __('lblTransfer');?>: <?php echo count($tpl['transfer_arr']) == 2 ? __('lblRoundTrip', true, false) : __('lblSingle', true, false);?></h4>
			<div class="inv-body">
				<div class="inv-kv"><span><?php __('lblPassengers');?></span><span><?php echo (int) $b['passengers'];?></span></div>
				<div class="inv-kv"><span><?php __('lblPayment');?></span><span><?php echo isset($payment_methods[$b['payment_method']]) ? $payment_methods[$b['payment_method']] : '';?></span></div>
				<?php foreach (array('c_airline_company' => 'lblBookingAirlineCompany', 'c_flight_number' => 'lblBookingFlightNumber', 'c_destination_address' => 'lblBookingDestAddress') as $k => $lbl)
				{
					if (!empty($b[$k])) { ?><div class="inv-kv"><span><?php __($lbl);?></span><span><?php echo pjSanitize::clean($b[$k]);?></span></div><?php }
				}
				if (!empty($b['c_flight_time'])) { ?><div class="inv-kv"><span><?php __('lblFlightTime');?></span><span><?php echo date($tpl['option_arr']['o_time_format'], strtotime($b['c_flight_time']));?></span></div><?php }
				?>
			</div>
		</div>
	</div>

	<div class="inv-row">
		<div class="inv-col">
			<h4><?php __('lblPickup');?></h4>
			<div class="inv-body">
				<div class="inv-kv"><span><?php __('lblDateAndTime');?></span><span><?php echo date($fmt, strtotime($b['booking_date'] . ' ' . $b['booking_time']));?></span></div>
				<div class="inv-route"><span><?php __('lblFrom');?></span><span><?php echo $from ? $loc($b['from_location'], $b['from_address']) : $loc($b['to_location'], $b['to_address']);?></span></div>
				<div class="inv-route"><span><?php __('lblTo');?></span><span><?php echo $from ? $loc($b['to_location'], $b['to_address']) : $loc($b['from_location'], $b['from_address']);?></span></div>
			</div>
		</div>
		<?php if ($b['has_return'] == 'T') { ?>
		<div class="inv-col">
			<h4><?php __('lblReturn');?></h4>
			<div class="inv-body">
				<div class="inv-kv"><span><?php __('lblDateAndTime');?></span><span><?php echo date($fmt, strtotime($b['return_date'] . ' ' . $b['return_time']));?></span></div>
				<div class="inv-route"><span><?php __('lblFrom');?></span><span><?php echo $from ? $loc($b['to_location'], $b['to_address']) : $loc($b['from_location'], $b['from_address']);?></span></div>
				<div class="inv-route"><span><?php __('lblTo');?></span><span><?php echo $from ? $loc($b['from_location'], $b['from_address']) : $loc($b['to_location'], $b['to_address']);?></span></div>
			</div>
		</div>
		<?php } else { ?><div style="flex:1"></div><?php } ?>
	</div>

	<table class="inv-sum">
		<tr><td><?php __('lblSubTotal');?></td><td><?php echo pjCurrency::formatPrice($sub);?></td></tr>
		<?php if ($disc > 0) { ?>
		<tr class="inv-disc"><td><?php __('lblBookingDiscount');?><?php if (!empty($b['voucher_code'])) { ?><span class="inv-code"><?php echo pjSanitize::clean($b['voucher_code']);?></span><?php } ?></td><td>-<?php echo pjCurrency::formatPrice($disc);?></td></tr>
		<?php } ?>
		<?php if ($tax > 0) { ?><tr><td><?php __('lblTax');?></td><td><?php echo pjCurrency::formatPrice($tax);?></td></tr><?php } ?>
		<tr class="inv-tot"><td><?php __('lblTotal');?></td><td><?php echo pjCurrency::formatPrice($b['total']);?></td></tr>
		<?php if ($dep > 0) { ?><tr><td><?php __('lblDeposit');?></td><td><?php echo pjCurrency::formatPrice($dep);?></td></tr><?php } ?>
	</table>
</div>
