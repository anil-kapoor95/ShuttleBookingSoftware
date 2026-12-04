<?php
/**
 * Theme 11 – Step 2 (Select vehicle): showcase cards.
 * Included from pjActionLines.php. Keeps every hook the booking script relies on:
 * a.pjSbsAvailableTime[data-*], li.pjSbsAvailbleTime / li.pjSbsAvailbleReturnTime, .pjSbsDestMessage*, #pjSbsLinesForm_<index>, .pjSbsStepLink.
 */
$STORE = @$_SESSION[$controller->defaultStore];
$SEARCH = @$_SESSION[$controller->defaultStore]['search'];
$passengers = !empty($SEARCH['passengers']) ? $SEARCH['passengers'] : 0;
$traveling = $SEARCH['traveling'];
$index = $controller->_get->toInt('index');
$t11_opt = $tpl['option_arr'];

/* "Transfer on {DATE} for {PASSENGERS} passengers from {FROM} to {TO}" line + the destination name */
$t11_title = function($travel, $date) use ($passengers, $SEARCH, $tpl) {
	$str = $passengers != 1 ? __('front_transfer_text', true) : __('front_transfer_text_1', true);
	$str = str_replace("{DATE}", $date, $str);
	$str = str_replace("{PASSENGERS}", $SEARCH['passengers'], $str);
	$from = $travel == 'from' ? $tpl['from_location']['title'] : $tpl['to_location']['title'];
	$to = $travel == 'from' ? $tpl['to_location']['title'] : $tpl['from_location']['title'];
	$str = str_replace("{FROM}", '<strong>' . pjSanitize::html($from) . '</strong>', $str);
	$str = str_replace("{TO}", '<strong>' . pjSanitize::html($to) . '</strong>', $str);
	return array($str, pjSanitize::html($to));
};

/* one vehicle card; $is_return switches between the outbound and the return-trip variants of the same markup */
$t11_card = function($v, $travel, $destination, $is_return, $book_time_arr, $date) use ($tpl, $STORE, $SEARCH, $passengers, $t11_opt) {
	$duration = 0;
	$duration_text = '';
	if (!empty($v['line_detail_arr']))
	{
		$d = $v['line_detail_arr'];
		$duration = (int) ($travel == 'from' ? $d['duration_dropoff'] : $d['duration_pickup']);
		$duration_text = $duration . ' ' . __('front_minutes', true);
	}
	$image = NULL;
	if (!empty($v['thumb_path']) && file_exists(PJ_INSTALL_PATH . $v['thumb_path']))
	{
		$image = PJ_INSTALL_URL . $v['thumb_path'];
	}
	$loc = $travel == 'from' ? pjSanitize::html($tpl['from_location']['title']) : pjSanitize::html($tpl['to_location']['title']);
	$select_title = str_replace("{LOC}", $loc, $is_return ? __('front_select_pickup_time', true) : __('front_select_departure_time', true));

	$chips = '';
	$available = 0;
	$arriving_message = '';
	$selected_label = '';
	if (!empty($v['timetable_arr']))
	{
		$iso_date = pjDateTime::formatDate($date, $t11_opt['o_date_format']);
		$time_arr = explode("|", $v['timetable_arr']['time']);
		foreach ($time_arr as $time)
		{
			$time_ts = strtotime($time);
			if ($travel == 'to')
			{
				$time_ts = $time_ts - ($duration * 60);
			}
			$iso_time = date('H:i', $time_ts);
			$time_ts = strtotime($iso_date . ' ' . $iso_time);
			$shown = date($t11_opt['o_time_format'], $time_ts);
			$booked = false;
			if ($is_return)
			{
				$booked = isset($STORE['return_time']) && $STORE['return_time'] == $iso_time && isset($STORE['return_line_id']) && $STORE['return_line_id'] == $v['id'];
			} else {
				$booked = isset($STORE['time']) && $STORE['time'] == $iso_time && isset($STORE['line_id']) && $STORE['line_id'] == $v['id'];
			}
			if ($booked)
			{
				$arriving_message = __('front_arriving_in_msg', true);
				$arriving_message = str_replace("{LOC}", $destination, $arriving_message);
				$arriving_message = str_replace("{TIME}", date($t11_opt['o_time_format'], $time_ts + ($duration * 60)), $arriving_message);
				$selected_label = $shown;
			}
			if ((!empty($book_time_arr) && array_key_exists($iso_time, $book_time_arr) && $book_time_arr[$iso_time] + $passengers > (int) $v['seats']) || $time_ts < time())
			{
				$chips .= '<li class="hour hour-unavailable"><a href="#" class="pjSbsUnavailableTime">' . $shown . '</a></li>';
			} else {
				$available++;
				$cls = $is_return ? 'hour hour-available' . ($booked ? ' hour-booked' : '') . ' pjSbsAvailbleReturnTime' : 'hour' . ($booked ? ' hour-booked' : ' hour-available') . ' pjSbsAvailbleTime';
				$chips .= '<li class="' . $cls . '"><a href="#" class="pjSbsAvailableTime" data-return="' . ($is_return ? 1 : 0) . '" data-line_id="' . $v['id'] . '" data-duration="' . $duration . '" data-time="' . $iso_time . '" data-dest="' . $destination . '">' . $shown . '</a></li>';
			}
		}
	}
	$msg_cls = $is_return ? 'pjSbsReturnDestMessage' : 'pjSbsDestMessage';
	?>
	<div class="pjSbs-car pjSbs11-card<?php echo $selected_label !== '' ? ' pjSbs11-has' : NULL;?>">
		<div class="pjSbs11-img">
			<div class="pjSbs11-price">
				<small><?php __('front_total');?></small>
				<strong><?php echo pjCurrency::formatPrice($v['price_arr']['total']);?></strong>
			</div>
			<?php
			if ($image !== NULL)
			{
				?><img src="<?php echo $image;?>" alt="<?php echo pjSanitize::html($v['title']);?>"><?php
			} else {
				include dirname(__FILE__) . '/elements/car.php';
			}
			?>
		</div>
		<div class="pjSbs11-body">
			<h3><?php echo pjSanitize::html($v['title']);?></h3>
			<div class="pjSbs11-chips">
				<span class="pjSbs11-chip" title="<?php echo pjSanitize::html(__('front_passengers', true));?>"><span class="glyphicon glyphicon-user"></span> <?php echo pjSanitize::html($v['seats']);?></span>
				<?php if ($duration_text !== '') { ?><span class="pjSbs11-chip" title="<?php echo pjSanitize::html(__('front_duration', true));?>"><span class="glyphicon glyphicon-time"></span> <?php echo pjSanitize::html($duration_text);?></span><?php } ?>
			</div>
			<?php if (!empty($v['description'])) { ?><p class="pjSbs11-desc"><?php echo nl2br(pjSanitize::html($v['description']));?></p><?php } ?>
			<ul class="pjSbs11-checks"><li><?php __('front_price_for_all_passengers');?></li><li><?php __('front_includes_all_taxes');?></li></ul>
			<label class="<?php echo $msg_cls;?> <?php echo $msg_cls;?>-line-<?php echo $v['id'];?> pjSbs11-note" style="display: <?php echo !empty($arriving_message) ? '' : 'none';?>;"><?php echo $arriving_message;?></label>
		</div>
		<div class="pjSbs11-foot">
			<div class="pjSbs11-trig">
				<span class="pjSbs11-trig-txt" data-default="<?php echo pjSanitize::html(__('front_choose_departure_time', true));?>"><?php echo $selected_label !== '' ? pjSanitize::html($selected_label) : pjSanitize::html(__('front_choose_departure_time', true));?></span>
				<span class="pjSbs11-trig-n"><?php __('front_times_available');?> <b><?php echo $available;?></b></span>
			</div>
		</div>
		<div class="pjSbs11-ov">
			<div class="pjSbs11-ovh"><?php echo $select_title;?></div>
			<ul class="list-inline hours"><?php echo $chips;?></ul>
		</div>
	</div>
	<?php
};
?>
<div class="pjSbs-body pjSbs11-lines">
	<?php
	if (!empty($tpl['line_arr']))
	{
		$t11 = $t11_title($traveling, $SEARCH['booking_date']);
		$iso_booking = $SEARCH['booking_date'];
		?>
		<?php if (isset($SEARCH['has_return'])) { ?><span class="pjSbs11-trip"><?php __('front_departure');?></span><?php } ?>
		<div class="pjSbs-service-info"><p><?php echo $t11[0];?></p></div>
		<div class="pjSbs11-grid">
			<?php
			foreach ($tpl['line_arr'] as $v)
			{
				$book_time_arr = isset($tpl['book_time_arr'][$v['id']]) ? $tpl['book_time_arr'][$v['id']] : array();
				$t11_card($v, $traveling, $t11[1], false, $book_time_arr, $SEARCH['booking_date']);
			}
			?>
		</div>
		<?php
	} else {
		?>
		<div class="pjSbs-service-info"><p><?php __('front_no_available_shuttles');?></p></div>
		<?php
	}
	if (isset($SEARCH['has_return']))
	{
		$return_traveling = $SEARCH['traveling'] == 'from' ? 'to' : 'from';
		$t11r = $t11_title($return_traveling, $SEARCH['return_date']);
		if (!empty($tpl['return_line_arr']))
		{
			?>
			<span class="pjSbs11-trip"><?php __('front_return_trip');?></span>
			<div class="pjSbs-service-info"><p><?php echo $t11r[0];?></p></div>
			<div class="pjSbs11-grid">
				<?php
				foreach ($tpl['return_line_arr'] as $v)
				{
					$book_time_arr = isset($tpl['return_book_time_arr'][$v['id']]) ? $tpl['return_book_time_arr'][$v['id']] : array();
					$t11_card($v, $return_traveling, $t11r[1], true, $book_time_arr, $SEARCH['return_date']);
				}
				?>
			</div>
			<?php
		}
	}
	?>
	<div class="pjSbs-body-actions">
		<div class="row">
			<div class="col-sm-3 col-xs-12">
				<a href="#" data-load="loadSearch" class="btn btn-secondary btn-block pjSbsStepLink"><?php __('front_btn_back');?></a>
			</div>
			<?php
			if (!empty($tpl['line_arr']) || (isset($SEARCH['has_return']) && !empty($tpl['return_line_arr'])))
			{
				?>
				<div class="col-sm-3 col-sm-offset-6 col-xs-12">
					<form id="pjSbsLinesForm_<?php echo $index;?>" action="#" method="post">
						<input type="submit" value="<?php __('front_btn_checkout');?>" class="btn btn-primary btn-block">
					</form>
				</div>
				<?php
			}
			?>
		</div>
	</div>
</div>
