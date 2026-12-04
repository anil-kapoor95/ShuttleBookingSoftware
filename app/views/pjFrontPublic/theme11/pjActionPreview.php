<?php
/* Theme 11 confirm (step 4). Same form id / hidden field as the default view. */
$SEARCH = @$_SESSION[$controller->defaultStore]['search'];
$STORE = @$_SESSION[$controller->defaultStore];
$FORM = @$_SESSION[$controller->defaultForm];
$traveling = $SEARCH['traveling'];
$index = $controller->_get->toInt('index');
$O = $tpl['option_arr'];
$t11row = function($label, $value) {
	if ($value === NULL || $value === '') { return; }
	?><li><span><?php echo $label;?></span><strong><?php echo $value;?></strong></li><?php
};
$from = pjSanitize::html($tpl['from_location']['title']);
$to = pjSanitize::html($tpl['to_location']['title']);
$pick_ts = strtotime(pjDateTime::formatDate($SEARCH['booking_date'], $O['o_date_format']) . ' ' . $STORE['time']);
$pick_text = date($O['o_date_format'] . ', ' . $O['o_time_format'], $pick_ts);
$fv = function($k) use ($FORM) { return isset($FORM[$k]) && $FORM[$k] !== '' ? pjSanitize::clean($FORM[$k]) : NULL; };
$t11_pay_rows = array();
if ($O['o_payment_disable'] == 'No' && isset($FORM['payment_method']) && $FORM['payment_method'] != '')
{
	$pms = __('payment_methods', true, false);
	$t11_pay_rows[] = array(__('front_payment_medthod', true), isset($pms[$FORM['payment_method']]) ? $pms[$FORM['payment_method']] : pjSanitize::html($FORM['payment_method']));
	if ($FORM['payment_method'] == 'bank')
	{
		$t11_pay_rows[] = array(__('front_bank_account', true), nl2br(pjSanitize::html($tpl['bank_account'])));
	}
}
include_once dirname(__FILE__) . '/../elements/header.php';
?>
<div class="pjSbs-body pjSbs11-checkout">
	<form id="pjSbsPreviewForm_<?php echo $index;?>" action="#" method="post">
		<input type="hidden" name="sbs_preview" value="1" />
		<div class="pjSbs11-cgrid">
			<div class="pjSbs11-main">
				<div class="pjSbs-box pjSbs11-card2">
					<div class="pjSbs-box-title"><?php __('front_personal_details');?></div>
					<ul class="pjSbs11-dl">
						<?php
						$name_titles = __('personal_titles', true, false);
						$name = '';
						if (in_array($O['o_bf_include_title'], array(2, 3)) && $fv('c_title') && isset($name_titles[$FORM['c_title']])) { $name .= $name_titles[$FORM['c_title']] . ' '; }
						if (in_array($O['o_bf_include_fname'], array(2, 3))) { $name .= $fv('c_fname') . ' '; }
						if (in_array($O['o_bf_include_lname'], array(2, 3))) { $name .= $fv('c_lname'); }
						$t11row(__('front_name', true), trim($name));
						if (in_array($O['o_bf_include_email'], array(2, 3))) { $t11row(__('front_email', true), $fv('c_email')); }
						if (in_array($O['o_bf_include_phone'], array(2, 3))) { $t11row(__('front_phone', true), $fv('c_phone')); }
						if (in_array($O['o_bf_include_company'], array(2, 3))) { $t11row(__('front_company', true), $fv('c_company')); }
						if (in_array($O['o_bf_include_address'], array(2, 3))) { $t11row(__('front_address', true), $fv('c_address')); }
						if (in_array($O['o_bf_include_city'], array(2, 3))) { $t11row(__('front_city', true), $fv('c_city')); }
						if (in_array($O['o_bf_include_state'], array(2, 3))) { $t11row(__('front_state', true), $fv('c_state')); }
						if (in_array($O['o_bf_include_zip'], array(2, 3))) { $t11row(__('front_zip', true), $fv('c_zip')); }
						if (in_array($O['o_bf_include_country'], array(2, 3)) && !empty($tpl['country_arr']['country_title'])) { $t11row(__('front_country', true), pjSanitize::html($tpl['country_arr']['country_title'])); }
						if (in_array($O['o_bf_include_notes'], array(2, 3))) { $t11row(__('front_notes', true), $fv('c_notes') !== NULL ? nl2br($fv('c_notes')) : NULL); }
						?>
					</ul>
				</div>
				<?php
				$t11_fl_air = in_array($O['o_bf_include_airline_company'], array(2, 3)) ? $fv('c_airline_company') : NULL;
				$t11_fl_num = in_array($O['o_bf_include_flight_number'], array(2, 3)) ? $fv('c_flight_number') : NULL;
				$t11_fl_time = in_array($O['o_bf_include_flight_time'], array(2, 3)) ? $fv('c_flight_time') : NULL;
				$t11_fl_term = in_array($O['o_bf_include_terminal'], array(2, 3)) ? $fv('c_terminal') : NULL;
				if ($t11_fl_air || $t11_fl_num || $t11_fl_time || $t11_fl_term)
				{
					?>
					<div class="pjSbs-box pjSbs11-card2">
						<div class="pjSbs-box-title"><?php __('front_flight_details');?></div>
						<ul class="pjSbs11-dl">
							<?php
							$t11row(__('front_airline', true), $t11_fl_air);
							$t11row(__('front_flight_number', true), $t11_fl_num);
							$t11row($traveling == 'from' ? __('front_arrival_flight_time', true) : __('front_departure_flight_time', true), $t11_fl_time);
							$t11row(__('front_terminal', true), $t11_fl_term);
							?>
						</ul>
					</div>
					<?php
				}
				?>
			</div>
			<div class="pjSbs11-side">
				<?php include dirname(__FILE__) . '/elements/transfer.php'; ?>
				<div class="pjSbs11-actions">
					<a href="#" data-load="loadCheckout" class="btn btn-secondary pjSbsStepLink"><?php __('front_btn_back');?></a>
					<input type="submit" value="<?php __('front_btn_confirm');?>" class="btn btn-primary" />
				</div>
			</div>
		</div>
	</form>
</div>
