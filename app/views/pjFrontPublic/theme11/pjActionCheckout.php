<?php
/* Theme 11 checkout (step 3). Same form fields, names and validation hooks as the default view. */
$STORE = @$_SESSION[$controller->defaultStore];
$SEARCH = @$_SESSION[$controller->defaultStore]['search'];
$FORM = @$_SESSION[$controller->defaultForm];
$traveling = $SEARCH['traveling'];
$index = $controller->_get->toInt('index');
$O = $tpl['option_arr'];
$CLIENT = $controller->isFrontLogged() ? $_SESSION[$controller->defaultFrontClient] : array();
$t11field = function($name, $opt, $label, $icon, $formKey, $clientKey, $extra = '') use ($O, $FORM, $CLIENT) {
	if (!in_array($O[$opt], array(2, 3))) { return; }
	$val = isset($FORM[$formKey]) ? pjSanitize::clean($FORM[$formKey]) : (isset($CLIENT[$clientKey]) ? pjSanitize::clean($CLIENT[$clientKey]) : '');
	?>
	<div class="form-group pjSbs11-fg">
		<label><?php echo $label; ?></label>
		<div class="pjSbs11-inp"><i class="pjSbs11-ico pjSbs11-ico-<?php echo $icon;?>"></i>
			<input type="text" name="<?php echo $name;?>" class="form-control<?php echo $extra; echo ($O[$opt] == 3) ? ' required' : ''; ?>" value="<?php echo $val;?>" placeholder="<?php echo htmlspecialchars($label);?>" data-msg-required="<?php __('front_required_field');?>"<?php echo $name == 'c_email' ? ' data-msg-email="'.htmlspecialchars(__('front_invalid_email', true)).'"' : '';?>/>
		</div>
		<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
	</div>
	<?php
};
include_once dirname(__FILE__) . '/../elements/header.php';
?>
<div class="pjSbs-body pjSbs11-checkout">
	<form id="pjSbsCheckoutForm_<?php echo $index;?>" action="#" method="post" autocomplete="off" class="pjTbsCheckoutForm">
		<input type="hidden" name="sbs_checkout" value="1" />
		<div class="pjSbs11-cgrid">
			<div class="pjSbs11-main">
				<div class="pjSbs-box pjSbs11-card2">
					<div class="pjSbs-box-title"><?php __('front_personal_details');?></div>
					<?php
					if(!$controller->isFrontLogged())
					{
						$m = __('front_login_message', true);
						$m = str_replace("{STAG}", '<a href="#" class="pjCssLogin">', $m);
						$m = str_replace("{ETAG}", '</a>', $m);
					}else{
						$m = __('front_logout_message', true);
						$m = str_replace("{STAG}", '<a href="#" class="pjCssLogout">', $m);
						$m = str_replace("{ETAG}", '</a>', $m);
					}
					?>
					<p class="pjSbs11-note"><?php echo $m;?></p>
					<?php
					if (in_array($O['o_bf_include_title'], array(2, 3)))
					{
						?>
						<div class="form-group pjSbs11-fg">
							<label><?php __('front_title'); ?></label>
							<select name="c_title" class="form-control<?php echo ($O['o_bf_include_title'] == 3) ? ' required' : ''; ?>" data-msg-required="<?php __('front_required_field');?>">
								<option value="">----</option>
								<?php
								$name_titles = __('personal_titles', true, false);
								foreach (pjUtil::getTitles() as $v)
								{
									?><option value="<?php echo $v; ?>"<?php echo isset($FORM['c_title']) && $FORM['c_title'] == $v ? ' selected="selected"' : (isset($CLIENT['title']) && $CLIENT['title'] == $v ? ' selected="selected"' : ''); ?>><?php echo $name_titles[$v]; ?></option><?php
								}
								?>
							</select>
							<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
						</div>
						<?php
					}
					?>
					<div class="pjSbs11-two">
						<?php
						$t11field('c_fname', 'o_bf_include_fname', __('front_fname', true), 'user', 'c_fname', 'fname');
						$t11field('c_lname', 'o_bf_include_lname', __('front_lname', true), 'user', 'c_lname', 'lname');
						$t11field('c_phone', 'o_bf_include_phone', __('front_phone', true), 'phone', 'c_phone', 'phone');
						$t11field('c_email', 'o_bf_include_email', __('front_email', true), 'mail', 'c_email', 'email', ' email');
						$t11field('c_company', 'o_bf_include_company', __('front_company', true), 'building', 'c_company', 'company');
						$t11field('c_address', 'o_bf_include_address', __('front_address', true), 'pin', 'c_address', 'address');
						$t11field('c_city', 'o_bf_include_city', __('front_city', true), 'pin', 'c_city', 'city');
						$t11field('c_state', 'o_bf_include_state', __('front_state', true), 'pin', 'c_state', 'state');
						$t11field('c_zip', 'o_bf_include_zip', __('front_zip', true), 'pin', 'c_zip', 'zip');
						?>
					</div>
					<?php
					if (in_array($O['o_bf_include_country'], array(2, 3)))
					{
						?>
						<div class="form-group pjSbs11-fg">
							<label><?php __('front_country'); ?></label>
							<select name="c_country" class="form-control<?php echo ($O['o_bf_include_country'] == 3) ? ' required' : ''; ?>" data-msg-required="<?php __('front_required_field');?>">
								<option value="">----</option>
								<?php
								foreach ($tpl['country_arr'] as $v)
								{
									?><option value="<?php echo $v['id']; ?>"<?php echo isset($FORM['c_country']) ? ($FORM['c_country'] == $v['id'] ? ' selected="selected"' : '') : (isset($CLIENT['country_id']) && $CLIENT['country_id'] == $v['id'] ? ' selected="selected"' : ''); ?>><?php echo $v['country_title']; ?></option><?php
								}
								?>
							</select>
							<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
						</div>
						<?php
					}
					?>
				</div>
				<div class="pjSbs-box pjSbs11-card2">
					<div class="pjSbs-box-title"><?php __('front_payment');?></div>
					<?php
					if($O['o_payment_disable'] == 'No')
					{
						$plugins_payment_methods = pjObject::getPlugin('pjPayments') !== NULL ? pjPayments::getPaymentMethods() : array();
						$haveOnline = $haveOffline = false;
						foreach ($tpl['payment_titles'] as $k => $v)
						{
							if ((int) $tpl['payment_option_arr'][$k]['is_active'] == 1)
							{
								if ($k != 'cash' && $k != 'bank') { $haveOnline = true; } else { $haveOffline = true; }
							}
						}
						$pm_list = array();
						foreach ($tpl['payment_titles'] as $k => $v)
						{
							if (array_key_exists($k, $plugins_payment_methods) && (!isset($tpl['payment_option_arr'][$k]['is_active']) || $tpl['payment_option_arr'][$k]['is_active'] == 0)) { continue; }
							if (($k == 'cash' || $k == 'bank') && (int) $tpl['payment_option_arr'][$k]['is_active'] != 1) { continue; }
							$pm_list[$k] = $v;
						}
						$pm_sel = isset($FORM['payment_method']) ? $FORM['payment_method'] : '';
						?>
						<div class="form-group pjSbs11-fg">
							<div class="pjSbs11-pills">
								<?php foreach ($pm_list as $k => $v) { ?>
									<button type="button" class="pjSbs11-pill<?php echo $pm_sel == $k ? ' on' : '';?>" data-val="<?php echo $k;?>"><?php echo $v;?></button>
								<?php } ?>
							</div>
							<select id="trPaymentMethod_<?php echo $index;?>" name="payment_method" class="form-control required pjSbs11-pmsel" data-msg-required="<?php __('front_required_field');?>">
								<option value="">----</option>
								<?php foreach ($pm_list as $k => $v) { ?>
									<option value="<?php echo $k; ?>"<?php echo $pm_sel == $k ? ' selected="selected"' : ''; ?>><?php echo $v; ?></option>
								<?php } ?>
							</select>
							<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
						</div>
						<div class="form-group pjSbsBankWrap" style="display: <?php echo $pm_sel != 'bank' ? 'none' : 'block'; ?>">
							<label><?php __('front_bank_account')?></label>
							<div class="text-muted"><strong><?php echo nl2br(pjSanitize::html($tpl['bank_account'])); ?></strong></div>
						</div>
						<?php
					}
					if (in_array($O['o_bf_include_captcha'], array(2, 3)))
					{
						?>
						<div class="form-group pjSbs11-fg">
							<label><?php __('front_captcha'); ?></label>
							<?php
							if($O['o_captcha_type_front'] == 'system')
							{
								?>
								<div class="pjSbs11-cap">
									<div class="pjSbs11-capimg"><img id="pjTbsImage_<?php echo $index;?>" src="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFrontEnd&amp;action=pjActionCaptcha&amp;rand=<?php echo rand(1, 99999); ?><?php echo $controller->_get->check('session_id') ? '&session_id=' . $controller->_get->toString('session_id') : '';?>" alt="Captcha" style="vertical-align: middle; cursor: pointer;" /></div>
									<div class="pjSbs11-capin">
										<input type="text" name="captcha" class="form-control<?php echo ($O['o_bf_include_captcha'] == 3) ? ' required' : ''; ?>" autocomplete="off" placeholder="<?php echo htmlspecialchars(__('front_captcha', true));?>" data-msg-required="<?php __('front_required_field'); ?>" data-msg-remote="<?php __('front_incorrect_captcha');?>"/>
										<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
									</div>
								</div>
								<?php
							}else{
								?>
								<div id="g-recaptcha" class="g-recaptcha" data-sitekey="<?php echo $O['o_captcha_site_key_front'] ?>"></div>
								<input type="hidden" id="recaptcha" name="recaptcha" class="recaptcha<?php echo ($O['o_bf_include_captcha'] == 3) ? ' required' : ''; ?>" autocomplete="off" data-msg-required="<?php __('front_4_v_captcha');?>" data-msg-remote="<?php __('front_4_v_captcha_incorrect');?>"/>
								<?php
							}
							?>
						</div>
						<?php
					}
					?>
					<div class="form-group pjSbs11-fg">
						<div class="checkbox">
							<label><input type="checkbox" name="terms" class="required" data-msg-required="<?php __('front_required_field'); ?>"/> <?php __('front_agree');?> <a href="#" class="pjTbModalTrigger" data-toggle="modal" data-target="#pjNcbTermModal" data-title="<?php __('front_terms_title');?>"><?php __('front_terms_conditions');?></a></label>
						</div>
						<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
					</div>
				</div>
			</div>
			<div class="pjSbs11-side">
				<div class="pjSbsPriceBox" id="pjSbsPriceBox_<?php echo $index;?>"><?php include dirname(__FILE__) . '/elements/pricebox.php'; ?></div>
				<?php
				if(in_array($O['o_bf_include_airline_company'], array(2, 3)) || in_array($O['o_bf_include_flight_number'], array(2, 3)) || in_array($O['o_bf_include_flight_time'], array(2, 3)) || in_array($O['o_bf_include_terminal'], array(2, 3)))
				{
					?>
					<div class="pjSbs-box pjSbs11-card2 pjSbs11-flight">
						<div class="pjSbs-box-title"><?php __('front_flight_details');?></div>
						<p class="pjSbs11-note"><?php __('front_flight_details_desc');?></p>
						<div class="pjSbs11-two">
							<?php
							$t11field('c_airline_company', 'o_bf_include_airline_company', __('front_airline', true), 'plane', 'c_airline_company', '_');
							$t11field('c_flight_number', 'o_bf_include_flight_number', __('front_flight_number', true), 'plane', 'c_flight_number', '_');
							if (in_array($O['o_bf_include_flight_time'], array(2, 3)))
							{
								$ft_label = $traveling == 'from' ? __('front_arrival_flight_time', true) : __('front_departure_flight_time', true);
								?>
								<div class="form-group pjSbs11-fg">
									<label class="control-label"><?php echo $ft_label;?></label>
									<div class="input-group time-pick">
										<span class="input-group-addon"><i class="pjSbs11-ico pjSbs11-ico-clock"></i></span>
										<input type="text" name="c_flight_time" class="form-control<?php echo ($O['o_bf_include_flight_time'] == 3) ? ' required' : ''; ?>" value="<?php echo isset($FORM['c_flight_time']) ? pjSanitize::clean($FORM['c_flight_time']) : '';?>" data-msg-required="<?php __('front_required_field');?>"/>
									</div>
									<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
								</div>
								<?php
							}
							$t11field('c_terminal', 'o_bf_include_terminal', __('front_terminal', true), 'pin', 'c_terminal', '_');
							?>
						</div>
					</div>
					<?php
				}
				?>
				<div class="pjSbs11-actions">
					<a href="#" data-load="loadLines" class="btn btn-secondary pjSbsStepLink"><?php __('front_btn_back');?></a>
					<input type="submit" value="<?php __('front_btn_preview');?>" class="btn btn-primary" />
				</div>
			</div>
		</div>
	</form>
</div>
