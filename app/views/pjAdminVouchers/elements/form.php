<?php
/**
 * Voucher form, shared by Add and Edit. $tpl['arr'] is set when editing.
 */
$vr = isset($tpl['arr']) ? $tpl['arr'] : array();
$v = function ($key, $default = '') use ($vr) { return isset($vr[$key]) && $vr[$key] !== NULL ? $vr[$key] : $default; };
$valid = $v('valid', 'period');
$type = $v('type', 'percent');
$every = $v('every', 'monday');
$status = $v('status', 'T');
$days = __('days', true);
$vl = isset($tpl['vl_arr']) ? $tpl['vl_arr'] : array();
$filter = __('filter', true, false);
$req = pjSanitize::html(__('plugin_base_this_field_is_required', true));
?>
<div class="vch-admin">
	<div class="row">
		<div class="col-lg-8">
			<div class="ibox float-e-margins vch-card">
				<div class="ibox-title"><h5><i class="fa fa-ticket"></i> <?php __('lblVoucherSecDetails'); ?></h5></div>
				<div class="ibox-content">
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label class="control-label"><?php __('lblVoucherCode'); ?></label>
								<div class="input-group">
									<input type="text" id="code" name="code" class="form-control input-lg required vch-code" maxlength="50" value="<?php echo pjSanitize::html($v('code')); ?>" autocomplete="off" data-msg-required="<?php echo $req; ?>" data-msg-remote="<?php __('lblVoucherCodeExists'); ?>"/>
									<span class="input-group-btn"><button type="button" id="btnGenerateCode" class="btn btn-default btn-lg"><i class="fa fa-random"></i> <?php __('lblVoucherGenerate'); ?></button></span>
								</div>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-sm-6">
							<div class="form-group">
								<label class="control-label"><?php __('lblVoucherType'); ?></label>
								<select id="type" name="type" class="form-control">
									<option value="percent"<?php echo $type == 'percent' ? ' selected="selected"' : NULL; ?>><?php __('lblVoucherTypePercent'); ?></option>
									<option value="amount"<?php echo $type == 'amount' ? ' selected="selected"' : NULL; ?>><?php __('lblVoucherTypeAmount'); ?></option>
								</select>
							</div>
						</div>
						<div class="col-sm-6">
							<div class="form-group">
								<label class="control-label"><?php __('lblVoucherDiscount'); ?></label>
								<div class="input-group">
									<input type="text" id="discount" name="discount" class="form-control required" value="<?php echo pjSanitize::html($v('discount')); ?>" data-msg-required="<?php echo $req; ?>" data-msg-max="<?php __('lblVoucherPercentMax'); ?>"/>
									<span class="input-group-addon" id="vchSuffix"><?php echo $type == 'percent' ? '%' : pjSanitize::html($tpl['option_arr']['o_currency']); ?></span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			
			<div class="ibox float-e-margins vch-card">
				<div class="ibox-title"><h5><i class="fa fa-calendar"></i> <?php __('lblVoucherSecValidity'); ?></h5></div>
				<div class="ibox-content">
					<div class="row">
						<div class="col-sm-6 col-md-4">
							<div class="form-group">
								<label class="control-label"><?php __('lblVoucherValid'); ?></label>
								<select id="valid" name="valid" class="form-control">
									<option value="fixed"<?php echo $valid == 'fixed' ? ' selected="selected"' : NULL; ?>><?php __('lblVoucherValidFixed'); ?></option>
									<option value="period"<?php echo $valid == 'period' ? ' selected="selected"' : NULL; ?>><?php __('lblVoucherValidPeriod'); ?></option>
									<option value="recurring"<?php echo $valid == 'recurring' ? ' selected="selected"' : NULL; ?>><?php __('lblVoucherValidRecurring'); ?></option>
								</select>
							</div>
						</div>
						<div class="col-sm-6 col-md-4 vch-row vch-fixed vch-period">
							<div class="form-group">
								<label class="control-label"><?php __('lblVoucherDateFrom'); ?></label>
								<input type="date" id="date_from" name="date_from" class="form-control" value="<?php echo pjSanitize::html($v('date_from')); ?>"/>
							</div>
						</div>
						<div class="col-sm-6 col-md-4 vch-row vch-period">
							<div class="form-group">
								<label class="control-label"><?php __('lblVoucherDateTo'); ?></label>
								<input type="date" id="date_to" name="date_to" class="form-control" value="<?php echo pjSanitize::html($v('date_to')); ?>" data-msg-range="<?php __('lblVoucherDateRange'); ?>"/>
							</div>
						</div>
						<div class="col-sm-6 col-md-4 vch-row vch-recurring">
							<div class="form-group">
								<label class="control-label"><?php __('lblVoucherEvery'); ?></label>
								<select id="every" name="every" class="form-control">
									<?php foreach (pjVoucherModel::$weekdays as $i => $d) { ?>
										<option value="<?php echo $d; ?>"<?php echo $every == $d ? ' selected="selected"' : NULL; ?>><?php echo isset($days[$i]) ? pjSanitize::html($days[$i]) : $d; ?></option>
									<?php } ?>
								</select>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-sm-6 col-md-4">
							<div class="form-group">
								<label class="control-label"><?php __('lblVoucherTimeFrom'); ?></label>
								<input type="time" id="time_from" name="time_from" class="form-control required" value="<?php echo pjSanitize::html(substr($v('time_from', '00:00:00'), 0, 5)); ?>" data-msg-required="<?php echo $req; ?>"/>
							</div>
						</div>
						<div class="col-sm-6 col-md-4">
							<div class="form-group">
								<label class="control-label"><?php __('lblVoucherTimeTo'); ?></label>
								<input type="time" id="time_to" name="time_to" class="form-control required" value="<?php echo pjSanitize::html(substr($v('time_to', '23:59:00'), 0, 5)); ?>" data-msg-required="<?php echo $req; ?>" data-msg-range="<?php __('lblVoucherDateRange'); ?>"/>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		
		<div class="col-lg-4">
			<div class="ibox float-e-margins vch-card">
				<div class="ibox-title"><h5><i class="fa fa-toggle-on"></i> <?php __('lblStatus'); ?></h5></div>
				<div class="ibox-content">
					<select id="status" name="status" class="form-control">
						<option value="T"<?php echo $status == 'T' ? ' selected="selected"' : NULL; ?>><?php echo $filter['active']; ?></option>
						<option value="F"<?php echo $status == 'F' ? ' selected="selected"' : NULL; ?>><?php echo $filter['inactive']; ?></option>
					</select>
				</div>
			</div>
			<div class="ibox float-e-margins vch-card">
				<div class="ibox-title"><h5><i class="fa fa-car"></i> <?php __('lblVoucherLines'); ?></h5></div>
				<div class="ibox-content">
					<div class="m-b-sm">
						<button type="button" id="vchAllLines" class="btn btn-xs btn-default"><i class="fa fa-check"></i> <?php __('lblVoucherAllLines'); ?></button>
					</div>
					<select name="line_id[]" id="line_id" multiple="multiple" class="form-control" data-placeholder="<?php echo pjSanitize::html(__('lblVoucherAllLines', true)); ?>" style="width:100%">
						<?php foreach ($tpl['line_arr'] as $f) { ?>
							<option value="<?php echo $f['id']; ?>"<?php echo isset($vl[$f['id']]) ? ' selected="selected"' : NULL; ?>><?php echo pjSanitize::html($f['name']); ?></option>
						<?php } ?>
					</select>
					<span class="help-block m-b-none"><?php __('lblVoucherLinesHint'); ?></span>
				</div>
			</div>
		</div>
	</div>
	
	<div class="ibox float-e-margins">
		<div class="ibox-content clearfix">
			<button type="submit" class="ladda-button btn btn-primary btn-lg btn-phpjabbers-loader pull-left" data-style="zoom-in">
				<span class="ladda-label"><?php __('btnSave', false, true); ?></span>
				<?php include $controller->getConstant('pjBase', 'PLUGIN_VIEWS_PATH') . 'pjLayouts/elements/button-animation.php'; ?>
			</button>
			<button type="button" class="btn btn-white btn-lg pull-right" onclick="window.location.href='<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjAdminVouchers&action=pjActionIndex';"><?php __('btnCancel'); ?></button>
		</div>
	</div>
</div>
<style type="text/css">
.vch-admin .vch-card .ibox-title h5 .fa { margin-right: 6px; opacity: .7; }
.vch-admin .vch-code { text-transform: uppercase; letter-spacing: 2px; font-weight: 700; }
.vch-admin .vch-card { margin-bottom: 20px; }
.vch-admin .select2-container--default .select2-selection--multiple { height: auto !important; min-height: 34px; padding: 2px 4px; overflow: visible; border-color: #e5e6e7; border-radius: 1px; }
.vch-admin .select2-container--default .select2-selection--multiple .select2-selection__rendered { display: flex; flex-wrap: wrap; align-items: center; gap: 4px; padding: 0 4px; white-space: normal; }
.vch-admin .select2-container--default .select2-selection--multiple .select2-selection__choice { margin: 2px 0; float: none; max-width: 100%; white-space: normal; }
.vch-admin .select2-container--default .select2-search--inline { float: none; flex: 1 1 60px; }
.vch-admin .select2-container--default .select2-search--inline .select2-search__field { margin-top: 0; width: 100% !important; min-width: 60px; }
.vch-admin .select2-selection__clear { display: none; }
.vch-admin #vchAllLines.active { background: #1a7bb9; border-color: #1a7bb9; color: #fff; }
</style>
<script type="text/javascript">
var myLabel = myLabel || {};
myLabel.currency = <?php echo json_encode($tpl['option_arr']['o_currency']); ?>;
</script>
