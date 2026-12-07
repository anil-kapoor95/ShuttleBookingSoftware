<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
class pjVoucherModel extends pjAppModel
{
	protected $primaryKey = 'id';
	
	protected $table = 'vouchers';
	
	protected $schema = array(
		array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
		array('name' => 'code', 'type' => 'varchar', 'default' => ':NULL'),
		array('name' => 'type', 'type' => 'enum', 'default' => 'percent'),
		array('name' => 'discount', 'type' => 'decimal', 'default' => ':NULL'),
		array('name' => 'valid', 'type' => 'enum', 'default' => 'period'),
		array('name' => 'date_from', 'type' => 'date', 'default' => ':NULL'),
		array('name' => 'date_to', 'type' => 'date', 'default' => ':NULL'),
		array('name' => 'time_from', 'type' => 'time', 'default' => ':NULL'),
		array('name' => 'time_to', 'type' => 'time', 'default' => ':NULL'),
		array('name' => 'every', 'type' => 'enum', 'default' => ':NULL'),
		array('name' => 'min_amount', 'type' => 'decimal', 'default' => ':NULL'),
		array('name' => 'max_discount', 'type' => 'decimal', 'default' => ':NULL'),
		array('name' => 'usage_limit', 'type' => 'int', 'default' => ':NULL'),
		array('name' => 'per_customer_limit', 'type' => 'int', 'default' => ':NULL'),
		array('name' => 'status', 'type' => 'enum', 'default' => 'T'),
		array('name' => 'created', 'type' => 'datetime', 'default' => ':NOW()')
	);
	
	public static $weekdays = array('sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday');
	
	public static function factory($attr=array())
	{
		return new self($attr);
	}
	
	/**
	 * Voucher codes are case-insensitive: trimmed, upper-cased, whitespace removed.
	 */
	public static function normalize($code)
	{
		return strtoupper(pjAppController::cleanText($code));
	}
	
	public static function isValidFormat($code)
	{
		return $code !== '' && strlen($code) <= 50 && preg_match('/^[A-Z0-9_.\-]+$/', $code);
	}
	
	/**
	 * True when at least one active voucher exists (the voucher box is hidden otherwise).
	 */
	public static function hasActive()
	{
		return pjVoucherModel::factory()->where('t1.status', 'T')->findCount()->getData() > 0;
	}
	
	/**
	 * Translatable message for an error key returned by check().
	 *
	 * @param string     $error Error key
	 * @param array|null $voucher Voucher row (used by the minimum amount message)
	 */
	public static function message($error, $voucher=NULL)
	{
		$map = array(
			'empty' => 'front_voucher_err_empty',
			'invalid' => 'front_voucher_err_invalid',
			'notfound' => 'front_voucher_err_notfound',
			'expired' => 'front_voucher_err_expired',
			'line' => 'front_voucher_err_line',
			'date' => 'front_voucher_err_date',
			'min' => 'front_voucher_err_min',
			'limit' => 'front_voucher_err_limit',
			'customer' => 'front_voucher_err_customer',
			'applied' => 'front_voucher_err_applied',
			'unapplied' => 'front_voucher_err_unapplied',
			'changed' => 'front_voucher_err_changed'
		);
		$key = isset($map[$error]) ? $map[$error] : $map['invalid'];
		$text = __($key, true);
		if ($error == 'min' && !empty($voucher))
		{
			$text = str_replace('%s', pjCurrency::formatPrice((float) $voucher['min_amount']), $text);
		}
		return $text;
	}
	
	/**
	 * Number of uses of a voucher; optionally only by one customer e-mail.
	 */
	public static function usageCount($voucher_id, $email=NULL, $exclude_booking_id=0)
	{
		// a use counts while its booking exists and is not cancelled (a cancelled or deleted booking frees the voucher)
		$pjUsageModel = pjVoucherUsageModel::factory()
			->join('pjBooking', "t2.id=t1.booking_id", 'inner')
			->where('t1.voucher_id', (int) $voucher_id)
			->where('t2.status <>', 'cancelled');
		if ($email !== NULL && $email !== '')
		{
			$pjUsageModel->where('t1.client_email', strtolower(trim($email)));
		}
		if ((int) $exclude_booking_id > 0)
		{
			$pjUsageModel->where('t1.booking_id !=', (int) $exclude_booking_id);
		}
		return (int) $pjUsageModel->findCount()->getData();
	}
	
	/**
	 * Validate a code for a booking. Every rule is checked here, on the server.
	 *
	 * @param string      $code     Voucher code (any case)
	 * @param array       $line_ids Vehicles (lines) of the booking: outbound and, if any, return
	 * @param string      $date     Booking date, Y-m-d
	 * @param string      $time     Booking time, H:i or H:i:s
	 * @param float       $subtotal Booking amount before the discount
	 * @param string|null $email    Customer e-mail (per-customer limit); unknown yet = not checked
	 * @param int         $exclude_booking_id Ignore usage of this booking when counting
	 * @return array array('status' => 'OK', 'voucher' => row) or array('status' => 'ERR', 'error' => key, 'voucher' => row|NULL)
	 */
	public static function check($code, $line_ids, $date, $time, $subtotal, $email=NULL, $exclude_booking_id=0)
	{
		$code = self::normalize($code);
		if ($code === '')
		{
			return array('status' => 'ERR', 'error' => 'empty', 'voucher' => NULL);
		}
		if (!self::isValidFormat($code))
		{
			return array('status' => 'ERR', 'error' => 'invalid', 'voucher' => NULL);
		}
		$arr = pjVoucherModel::factory()->where('t1.code', $code)->where('t1.status', 'T')->limit(1)->findAll()->getData();
		if (empty($arr))
		{
			return array('status' => 'ERR', 'error' => 'notfound', 'voucher' => NULL);
		}
		$arr = $arr[0];
		
		// a real date and a real time are required: a missing or broken time must not be read as midnight
		if (empty($date) || !preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $dm) || !checkdate((int) $dm[2], (int) $dm[3], (int) $dm[1])
			|| empty($time) || !preg_match('/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/', $time))
		{
			return array('status' => 'ERR', 'error' => 'date', 'voucher' => $arr);
		}
		if (strlen($time) == 5)
		{
			$time .= ':00';
		}
		$dt = strtotime($date . ' ' . $time);
		$valid = false;
		switch ($arr['valid'])
		{
			case 'fixed':
				$valid = $arr['date_from'] == date('Y-m-d', $dt)
					&& $dt >= strtotime($arr['date_from'] . ' ' . $arr['time_from'])
					&& $dt <= strtotime($arr['date_from'] . ' ' . $arr['time_to']);
				break;
			case 'period':
				$valid = $dt >= strtotime($arr['date_from'] . ' ' . $arr['time_from'])
					&& $dt <= strtotime($arr['date_to'] . ' ' . $arr['time_to']);
				break;
			case 'recurring':
				$day = date('Y-m-d', $dt);
				$valid = $arr['every'] == self::$weekdays[(int) date('w', $dt)]
					&& $dt >= strtotime($day . ' ' . $arr['time_from'])
					&& $dt <= strtotime($day . ' ' . $arr['time_to']);
				break;
		}
		if (!$valid)
		{
			return array('status' => 'ERR', 'error' => 'expired', 'voucher' => $arr);
		}
		
		// vehicles: no rows = every vehicle; every vehicle of the booking must be allowed
		$allowed = pjVoucherLineModel::factory()->where('t1.voucher_id', $arr['id'])->findAll()->getDataPair(null, 'line_id');
		if (!empty($allowed))
		{
			$allowed = array_map('intval', $allowed);
			foreach ((array) $line_ids as $line_id)
			{
				if ((int) $line_id > 0 && !in_array((int) $line_id, $allowed))
				{
					return array('status' => 'ERR', 'error' => 'line', 'voucher' => $arr);
				}
			}
		}
		
		// minimum booking amount (before the discount)
		if ($arr['min_amount'] !== NULL && (float) $arr['min_amount'] > 0 && round((float) $subtotal, 2) < round((float) $arr['min_amount'], 2))
		{
			return array('status' => 'ERR', 'error' => 'min', 'voucher' => $arr);
		}
		
		// total usage limit
		if ($arr['usage_limit'] !== NULL && (int) $arr['usage_limit'] > 0 && self::usageCount($arr['id'], NULL, $exclude_booking_id) >= (int) $arr['usage_limit'])
		{
			return array('status' => 'ERR', 'error' => 'limit', 'voucher' => $arr);
		}
		
		// per customer limit (by e-mail), once the e-mail is known
		if ($arr['per_customer_limit'] !== NULL && (int) $arr['per_customer_limit'] > 0 && $email !== NULL && trim($email) !== ''
			&& self::usageCount($arr['id'], $email, $exclude_booking_id) >= (int) $arr['per_customer_limit'])
		{
			return array('status' => 'ERR', 'error' => 'customer', 'voucher' => $arr);
		}
		
		return array('status' => 'OK', 'voucher' => $arr);
	}
	
	/**
	 * Discount for a subtotal: never more than the maximum discount (if set) or the subtotal, rounded to 2 decimals.
	 */
	public static function discountFor($voucher, $subtotal)
	{
		$subtotal = max(0, (float) $subtotal);
		$discount = $voucher['type'] == 'percent'
			? $subtotal * min(100, (float) $voucher['discount']) / 100
			: (float) $voucher['discount'];
		if ($voucher['max_discount'] !== NULL && (float) $voucher['max_discount'] > 0)
		{
			$discount = min($discount, (float) $voucher['max_discount']);
		}
		return round(min($discount, $subtotal), 2);
	}
}
?>
