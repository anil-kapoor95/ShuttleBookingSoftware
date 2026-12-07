<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
class pjAppController extends pjBaseAppController
{
	public $models = array();

	/**
	 * Generate (or return existing) CSRF token for the current session.
	 */
	public static function getCsrfToken()
	{
		if (empty($_SESSION['csrf_token']))
		{
			$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
		}
		return $_SESSION['csrf_token'];
	}

	/**
	 * Validate CSRF token. pjInput nulls raw $_POST/$_GET, so read request objects first.
	 */
	public static function validateCsrfToken()
	{
		$token = '';
		$reg = pjRegistry::getInstance();
		$post = $reg->get('_post');
		$get = $reg->get('_get');
		if (is_object($post) && $post->check('csrf_token')) {
			$token = (string) $post->toString('csrf_token');
		} elseif (is_object($get) && $get->check('csrf_token')) {
			$token = (string) $get->toString('csrf_token');
		} elseif (!empty($_POST['csrf_token'])) {
			$token = $_POST['csrf_token'];
		} elseif (!empty($_GET['csrf_token'])) {
			$token = $_GET['csrf_token'];
		} elseif (!empty($_SERVER['HTTP_X_CSRF_TOKEN'])) {
			$token = $_SERVER['HTTP_X_CSRF_TOKEN'];
		}
		if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], (string) $token))
		{
			header('HTTP/1.1 403 Forbidden');
			exit('Invalid CSRF token.');
		}
	}
	
	protected static function getAdminEmail()
	{
	    $arr = pjAuthUserModel::factory()->select('t1.email')->find(1)->getData();
	    
	    return $arr ? $arr['email'] : NULL;
	}
	protected static function getAdminPhone()
	{
	    $arr = pjAuthUserModel::factory()->select('t1.phone')->find(1)->getData();
	    
	    return $arr ? $arr['phone'] : NULL;
	}
	public function isClient()
	{
	    return $this->getRoleId() == 3;
	}
	public function getDirection()
	{
		$dir = 'ltr';
		if($this->getLocaleId() != false)
		{
			$locale_arr = pjLocaleModel::factory()->find($this->getLocaleId())->getData();
			$dir = $locale_arr['dir'];
		}
		return $dir;
	}
	
	public function beforeFilter()
	{
	    parent::beforeFilter();
	    
	    if(!in_array($this->_get->toString('controller'), array('pjFront')))
	    {
	        $this->appendJs('pjAdminCore.js');
	        // TODO: DELETE unnecessary files
	        #$this->appendCss('reset.css');
	        #$this->appendCss('pj-all.css', PJ_FRAMEWORK_LIBS_PATH . 'pj/css/');
	        $this->appendCss('admin.css');
	    }
	    
	    return true;
	}
	
	public function pjActionCheckInstall()
	{
	    $this->setLayout('pjActionEmpty');
	    
	    $result = array('status' => 'OK', 'code' => 200, 'text' => 'Operation succeeded', 'info' => array());
	    $folders = array('app/web/upload');
	    foreach ($folders as $dir)
	    {
	        if (!is_writable($dir))
	        {
	            $result['status'] = 'ERR';
	            $result['code'] = 101;
	            $result['text'] = 'Permission requirement';
	            $result['info'][] = sprintf('Folder \'<span class="bold">%1$s</span>\' is not writable. You need to set write permissions (chmod 777) to directory located at \'<span class="bold">%1$s</span>\'', $dir);
	        }
	    }
	    
	    return $result;
	}
    
	/**
	 * Sets some predefined role permissions and grants full permissions to Admin.
	 */
	public function pjActionAfterInstall()
	{
	    $this->setLayout('pjActionEmpty');
	    
	    $result = array('status' => 'OK', 'code' => 200, 'text' => 'Operation succeeded', 'info' => array());
	    
	    $pjAuthRolePermissionModel = pjAuthRolePermissionModel::factory();
	    $pjAuthUserPermissionModel = pjAuthUserPermissionModel::factory();
	    
	    $permissions = pjAuthPermissionModel::factory()->findAll()->getDataPair('key', 'id');
	    
	    $roles = array(1 => 'admin', 2 => 'editor');
	    foreach ($roles as $role_id => $role)
	    {
	        if (isset($GLOBALS['CONFIG'], $GLOBALS['CONFIG']["role_permissions_{$role}"])
	        && is_array($GLOBALS['CONFIG']["role_permissions_{$role}"])
	        && !empty($GLOBALS['CONFIG']["role_permissions_{$role}"]))
	        {
	            $pjAuthRolePermissionModel->reset()->where('role_id', $role_id)->eraseAll();
	            
	            foreach ($GLOBALS['CONFIG']["role_permissions_{$role}"] as $role_permission)
	            {
	                if($role_permission == '*')
	                {
	                    // Grant full permissions for the role
	                    foreach($permissions as $key => $permission_id)
	                    {
	                        $pjAuthRolePermissionModel->setAttributes(compact('role_id', 'permission_id'))->insert();
	                    }
	                    break;
	                }
	                else
	                {
	                    $hasAsterix = strpos($role_permission, '*') !== false;
	                    if($hasAsterix)
	                    {
	                        $role_permission = str_replace('*', '', $role_permission);
	                    }
	                    
	                    foreach($permissions as $key => $permission_id)
	                    {
	                        if($role_permission == $key || ($hasAsterix && strpos($key, $role_permission) !== false))
	                        {
	                            $pjAuthRolePermissionModel->setAttributes(compact('role_id', 'permission_id'))->insert();
	                        }
	                    }
	                }
	            }
	        }
	    }
	    if (isset($GLOBALS['CONFIG'], $GLOBALS['CONFIG']["listing_actions"])
	        && is_array($GLOBALS['CONFIG']["listing_actions"])
	        && !empty($GLOBALS['CONFIG']["listing_actions"]))
	    {
	        $pjAuthPermissionModel = pjAuthPermissionModel::factory();
	        foreach($GLOBALS['CONFIG']["listing_actions"] as $parent_key => $get_action)
	        {
	            $parent_arr = $pjAuthPermissionModel->reset()->where('`key`', $parent_key)->findAll()->getDataIndex(0);
	            if(!empty($parent_arr))
	            {
	                $data = array('parent_id' => ':NULL', 'key' => $get_action, 'inherit_id' => $parent_arr['id']);
	                $pjAuthPermissionModel->reset()->setAttributes($data)->insert();
	            }
	        }
	    }
	    pjAuthRoleModel::factory()->setAttributes(array('id' => 3, 'role' => 'Client', 'is_backend' => 'F', 'T'))->insert();
	    
	    // Grant full permissions to Admin
	    $user_id = 1; // Admin ID
	    $pjAuthUserPermissionModel->reset()->where('user_id', $user_id)->eraseAll();
	    foreach($permissions as $key => $permission_id)
	    {
	        $pjAuthUserPermissionModel->setAttributes(compact('user_id', 'permission_id'))->insert();
	    }
	    
	    return $result;
	}

	public function friendlyURL($str, $divider='-')
	{
		$str = mb_strtolower($str, mb_detect_encoding($str));
		$str = trim($str);
		$str = preg_replace('/[_|\s]+/', $divider, $str);
		$str = preg_replace('/\x{00C5}/u', 'AA', $str);
		$str = preg_replace('/\x{00C6}/u', 'AE', $str);
		$str = preg_replace('/\x{00D8}/u', 'OE', $str);
		$str = preg_replace('/\x{00E5}/u', 'aa', $str);
		$str = preg_replace('/\x{00E6}/u', 'ae', $str);
		$str = preg_replace('/\x{00F8}/u', 'oe', $str);
		$str = preg_replace('/[^a-z\x{0400}-\x{04FF}0-9-]+/u', '', $str);
		$str = preg_replace('/[-]+/', $divider, $str);
		$str = preg_replace('/^-+|-+$/', '', $str);
		return $str;
	}
	/**
	 * Text from the customer: zero-width characters removed and trimmed (a name made of invisible characters is empty).
	 */
	public static function cleanText($v)
	{
		$v = preg_replace('/[\x{200B}-\x{200D}\x{2060}\x{FEFF}\x{00AD}]/u', '', (string) $v);
		$r = preg_replace('/^[\s\p{Z}]+|[\s\p{Z}]+$/u', '', (string) $v);
		return $r === NULL ? trim((string) $v) : $r;
	}
	
	/**
	 * Cleans every text of a multi-language field set (zero-width characters and surrounding whitespace removed)
	 * and checks that the $required fields are filled for the first (lowest id) language.
	 * Returns array(cleaned_array, ok).
	 */
	public static function cleanI18n($arr, $required)
	{
		if (!is_array($arr) || empty($arr))
		{
			return array(array(), false);
		}
		ksort($arr);
		$blank = false;
		foreach ($arr as $loc => $fields)
		{
			if (!is_array($fields)) { continue; }
			foreach ($fields as $k => $v)
			{
				if (!is_array($v))
				{
					$arr[$loc][$k] = self::cleanText($v);
					if ($arr[$loc][$k] === '' && trim((string) $v) !== '' ) { $blank = true; }
					elseif ($arr[$loc][$k] === '' && (string) $v !== '') { $blank = true; }
				}
			}
		}
		$first = reset($arr);
		$ok = !$blank;
		foreach ($required as $k)
		{
			if (!isset($first[$k]) || $first[$k] === '') { $ok = false; }
		}
		return array($arr, $ok);
	}
	
	/**
	 * cleanText for every string inside an array (nested arrays too).
	 */
	public static function cleanDeep($v)
	{
		if (is_array($v))
		{
			foreach ($v as $k => $x) { $v[$k] = self::cleanDeep($x); }
			return $v;
		}
		return is_string($v) ? self::cleanText($v) : $v;
	}
	
	/**
	 * A phone number: digits with an optional leading +, spaces, dots, dashes and brackets; 5 to 15 digits.
	 */
	public static function isValidPhone($v)
	{
		$v = (string) $v;
		if (!preg_match('/^\+?[0-9][0-9\s().\-]{3,29}$/', $v))
		{
			return false;
		}
		$digits = strlen(preg_replace('/\D/', '', $v));
		return $digits >= 5 && $digits <= 15;
	}
	
	/**
	 * Strict date check for a value typed in the site date format (impossible days such as 99.99.9999 are refused).
	 * Returns the date as Y-m-d, or FALSE.
	 */
	public function strictDate($str)
	{
		$str = trim((string) $str);
		$fmt = $this->option_arr['o_date_format'];
		foreach (array('.', '-', '/') as $limiter)
		{
			if (strpos($fmt, $limiter) !== false)
			{
				$parts = explode($limiter, $str);
				$keys = explode($limiter, $fmt);
				if (count($parts) !== 3 || count($keys) !== 3)
				{
					return false;
				}
				$map = array();
				foreach ($keys as $i => $k)
				{
					if (!preg_match('/^\d+$/', $parts[$i]))
					{
						return false;
					}
					$map[$k] = (int) $parts[$i];
				}
				$m = isset($map['m']) ? $map['m'] : (isset($map['n']) ? $map['n'] : 0);
				$d = isset($map['d']) ? $map['d'] : (isset($map['j']) ? $map['j'] : 0);
				$y = isset($map['Y']) ? $map['Y'] : 0;
				if ($y < 1970 || $y > 2100 || !checkdate($m, $d, $y))
				{
					return false;
				}
				return sprintf('%04d-%02d-%02d', $y, $m, $d);
			}
		}
		return false;
	}
	
	/**
	 * Checks on the server that a vehicle + departure time really can be booked for the current search:
	 * the vehicle serves the route and has enough seats, the time is one of its timetable slots for that
	 * date, it is not in the past and the slot still has seats left. Returns array(time, duration) or FALSE.
	 * The duration always comes from the database, never from the browser.
	 */
	public function validateSlot($SEARCH, $line_id, $time, $is_return=false)
	{
		$line_id = (int) $line_id;
		if ($line_id <= 0 || trim((string) $time) === '' || strtotime($time) === false)
		{
			return false;
		}
		$location_id = (int) $SEARCH['location_id'];
		$dropoff_id = (int) $SEARCH['dropoff_id'];
		$passengers = (int) $SEARCH['passengers'];
		$traveling = $SEARCH['traveling'] == 'to' ? 'to' : 'from';
		if ($is_return)
		{
			if (!isset($SEARCH['has_return']) || empty($SEARCH['return_date']))
			{
				return false;
			}
			$traveling = $traveling == 'from' ? 'to' : 'from';
			$iso_date = $this->strictDate($SEARCH['return_date']);
		} else {
			$iso_date = $this->strictDate(@$SEARCH['booking_date']);
		}
		if ($iso_date === false || $passengers < 1)
		{
			return false;
		}
		$line = pjLineModel::factory()
			->where('t1.id', $line_id)
			->where('t1.location_id', $location_id)
			->where('t1.seats >=', $passengers)
			->where("(t1.id IN(SELECT `TLD`.line_id FROM `".pjLineDetailModel::factory()->getTable()."` AS `TLD` WHERE `TLD`.`location_id`='".$dropoff_id."'))")
			->findAll()->getDataIndex(0);
		if (empty($line))
		{
			return false;
		}
		$result = $this->pjActionGetLineDetails($line_id, $location_id, $dropoff_id, $traveling, $iso_date);
		if (empty($result['timetable_arr']) || empty($result['line_detail_arr']))
		{
			return false;
		}
		$d = $result['line_detail_arr'];
		$duration = (int) ($traveling == 'from' ? $d['duration_dropoff'] : $d['duration_pickup']);
		$want = date('H:i', strtotime($time));
		foreach (explode('|', $result['timetable_arr']['time']) as $t)
		{
			$ts = strtotime($t);
			if ($ts === false)
			{
				continue;
			}
			if ($traveling == 'to')
			{
				$ts = $ts - ($duration * 60);
			}
			$iso_time = date('H:i', $ts);
			if ($iso_time !== $want)
			{
				continue;
			}
			if (strtotime($iso_date . ' ' . $iso_time) < time())
			{
				return false;
			}
			$booked = 0;
			$rows = pjBookingModel::factory()
				->where('t1.location_id', $location_id)
				->where('t1.dropoff_id', $dropoff_id)
				->where('t1.status <>', 'cancelled')
				->where("((t1.line_id=".$line_id." AND t1.booking_date='".$iso_date."') OR (t1.return_line_id=".$line_id." AND t1.return_date='".$iso_date."'))")
				->findAll()->getData();
			foreach ($rows as $r)
			{
				if ((int) $r['line_id'] === $line_id && $r['booking_date'] == $iso_date && date('H:i', strtotime($r['booking_time'])) == $iso_time)
				{
					$booked += (int) $r['passengers'];
				}
				if (!empty($r['return_time']) && (int) $r['return_line_id'] === $line_id && $r['return_date'] == $iso_date && date('H:i', strtotime($r['return_time'])) == $iso_time)
				{
					$booked += (int) $r['passengers'];
				}
			}
			if ($booked + $passengers > (int) $line['seats'])
			{
				return false;
			}
			return array('time' => $iso_time, 'duration' => $duration);
		}
		return false;
	}
	
	public function calcPrices($line_id, $location_id, $traveling, $passengers, $option_arr)
	{
		$sub_total = 0;
		$tax = 0;
		$total = 0;
		$deposit = 0;
		
		$line_arr = pjLineDetailModel::factory()->where('t1.line_id', $line_id)->where('t1.location_id', $location_id)->findAll()->getDataIndex(0);
		
		if(!empty($line_arr))
		{
			$price_per_person = 0;
			if($traveling == 'from')
			{
				$price_per_person = (float) $line_arr['price_dropoff'];
			}else{
				$price_per_person = (float) $line_arr['price_pickup'];
			}
			$sub_total = $passengers * $price_per_person;
			$tax = ($sub_total * $option_arr['o_tax_payment']) / 100;
			$total = $sub_total + $tax;
			$deposit = 	($total * $option_arr['o_deposit_payment']) / 100;
		}
		return compact('sub_total', 'tax', 'total', 'deposit');
	}
	/**
	 * Tax, total and deposit for an amount after the voucher discount. One place, so every screen
	 * (checkout, confirm, saved booking, payment) calculates exactly the same way.
	 */
	public static function priceAfterDiscount($subtotal, $discount, $option_arr)
	{
		$subtotal_after = round(max(0, (float) $subtotal - (float) $discount), 2);
		$tax = round($subtotal_after * (float) $option_arr['o_tax_payment'] / 100, 2);
		$total = round($subtotal_after + $tax, 2);
		$deposit = round($total * (float) $option_arr['o_deposit_payment'] / 100, 2);
		return array('subtotal_after' => $subtotal_after, 'tax' => $tax, 'total' => $total, 'deposit' => $deposit);
	}
	
	/**
	 * Price of the whole booking (outbound + return) with the voucher, if any. The voucher is
	 * validated here on the server every time: nothing coming from the browser is trusted.
	 *
	 * @param array       $STORE        Session store (line_id, return_line_id, time ...)
	 * @param array       $SEARCH       Search data (passengers, dropoff_id, traveling, booking_date ...)
	 * @param string|null $voucher_code Voucher code
	 * @param string|null $email        Customer e-mail, when known (per-customer limit)
	 * @param int         $exclude_booking_id Booking to ignore when counting voucher usage
	 */
	public function calcSummary($STORE, $SEARCH, $voucher_code=NULL, $email=NULL, $exclude_booking_id=0)
	{
		$passengers = !empty($SEARCH['passengers']) ? $SEARCH['passengers'] : 0;
		$leg = $this->calcPrices($STORE['line_id'], $SEARCH['dropoff_id'], $SEARCH['traveling'], $passengers, $this->option_arr);
		$sub_total = (float) $leg['sub_total'];
		$line_ids = array((int) $STORE['line_id']);
		if (isset($SEARCH['has_return']) && !empty($STORE['return_line_id']))
		{
			$return_leg = $this->calcPrices($STORE['return_line_id'], $SEARCH['dropoff_id'], $SEARCH['traveling'] == 'from' ? 'to' : 'from', $passengers, $this->option_arr);
			$sub_total += (float) $return_leg['sub_total'];
			$line_ids[] = (int) $STORE['return_line_id'];
		}
		$sub_total = round($sub_total, 2);
		
		$date = !empty($SEARCH['booking_date']) ? pjDateTime::formatDate($SEARCH['booking_date'], $this->option_arr['o_date_format']) : NULL;
		$time = isset($STORE['time']) ? $STORE['time'] : NULL;
		
		$discount = 0;
		$voucher = NULL;
		$voucher_status = NULL;
		$voucher_msg = NULL;
		if ($voucher_code !== NULL && pjVoucherModel::normalize($voucher_code) !== '')
		{
			$check = pjVoucherModel::check($voucher_code, $line_ids, $date, $time, $sub_total, $email, $exclude_booking_id);
			if ($check['status'] == 'OK')
			{
				$voucher = $check['voucher'];
				$voucher_status = 'OK';
				$discount = pjVoucherModel::discountFor($voucher, $sub_total);
			} else {
				$voucher_status = $check['error'];
				$voucher_msg = pjVoucherModel::message($check['error'], $check['voucher']);
			}
		}
		$after = self::priceAfterDiscount($sub_total, $discount, $this->option_arr);
		
		return array(
			'sub_total' => $sub_total,
			'discount' => $discount,
			'subtotal_after' => $after['subtotal_after'],
			'tax' => $after['tax'],
			'total' => $after['total'],
			'deposit' => $after['deposit'],
			'voucher' => $voucher,
			'voucher_id' => $voucher ? (int) $voucher['id'] : 0,
			'voucher_code' => $voucher ? $voucher['code'] : NULL,
			'voucher_status' => $voucher_status,
			'voucher_msg' => $voucher_msg,
			'line_ids' => $line_ids
		);
	}
	
	public function pjActionGetLineDetails($line_id, $location_id, $dropoff_id, $traveling, $booking_date)
	{
		$week_number = date('w', strtotime($booking_date));
		$timetable_arr = pjTimetableModel::factory()
			->where('t1.status', 'T')
			->where('t1.location_id', $location_id)
			->where('t1.line_id', $line_id)
			->where('t1.direction', $traveling == 'from' ? 'departing' : 'arriving')
			->where("(t1.every LIKE '%$week_number%')")
			->findAll()
			->getDataIndex(0);
		$line_detail_arr = pjLineDetailModel::factory()->where('t1.line_id', $line_id)->where('t1.location_id', $dropoff_id)->findAll()->getDataIndex(0);
		return compact('timetable_arr', 'line_detail_arr');
	}
	public function getTokens($option_arr, $booking_arr, $salt, $locale_id)
	{
	    $name_titles = __('personal_titles', true, false);
	    $country = NULL;
	    $title = !empty($booking_arr['c_title']) ? $name_titles[$booking_arr['c_title']] : NULL;
	    $first_name = pjSanitize::clean($booking_arr['c_fname']);
	    $last_name = pjSanitize::clean($booking_arr['c_lname']);
	    $phone = pjSanitize::clean($booking_arr['c_phone']);
	    $email = pjSanitize::clean($booking_arr['c_email']);
	    
	    if((int) $booking_arr['client_id'] > 0)
	    {
	        $client = pjClientModel::factory()
	        ->select("t1.*, t2.content AS country_title")
	        ->join('pjMultiLang', "t2.model='pjBaseCountry' AND t2.foreign_id=t1.country_id AND t2.field='name' AND t2.locale='".$locale_id."'", 'left outer')
	        ->find($booking_arr['client_id'])
	        ->getData();
	        if (!empty($client))
	        {
	            $country = $client['country_title'];
	            $title = !empty($client['title']) ? $name_titles[$client['title']] : NULL;
	            if((int) $client['foreign_id'] > 0)
	            {
	                $user = pjAuthUserModel::factory()->find($client['foreign_id'])->getData();
	                if(!empty($user))
	                {
	                    $phone = pjSanitize::clean($user['phone']);
	                    $email = pjSanitize::clean($user['email']);
	                    $name_arr = pjUtil::splitName($user['name']);
	                    $first_name = $name_arr[0];
	                    $last_name = $name_arr[1];
	                }
	            }
	        }
	    }
	    
	    $sub_total = pjCurrency::formatPrice($booking_arr['sub_total']);
	    $tax = pjCurrency::formatPrice($booking_arr['tax']);
	    $total = pjCurrency::formatPrice($booking_arr['total']);
	    $deposit = pjCurrency::formatPrice($booking_arr['deposit']);
	    $voucher_code = !empty($booking_arr['voucher_code']) ? pjSanitize::html($booking_arr['voucher_code']) : NULL;
	    $voucher_discount = !empty($booking_arr['discount']) && (float) $booking_arr['discount'] > 0 ? pjCurrency::formatPrice($booking_arr['discount']) : NULL;
		
		$booking_date = NULL;
		if (isset($booking_arr['booking_date']) && !empty($booking_arr['booking_date']))
		{
			$tm = strtotime($booking_arr['booking_date'] . ' ' . $booking_arr['booking_time']);
			$booking_date = date($option_arr['o_date_format'] . ', ' . $option_arr['o_time_format'], $tm);
		}
		$return_date = NULL;
		if ($booking_arr['has_return'] == 'T' && isset($booking_arr['return_date']) && !empty($booking_arr['return_date']))
		{
			$tm = strtotime($booking_arr['return_date'] . ' ' . $booking_arr['return_time']);
			$return_date = date($option_arr['o_date_format'], $tm) . ', ' . date($option_arr['o_time_format'], $tm);
		}
		
		$flight_time = null;
		if(!empty($booking_arr['c_flight_time']))
		{
			$flight_time = date($option_arr['o_time_format'], strtotime($booking_arr['c_flight_time']));
		}
		$from = $booking_arr['traveling'] == 'from' ? $booking_arr['from_location'] . ' ('.pjSanitize::html($booking_arr['from_address']).')' : $booking_arr['to_location'] . ' ('.pjSanitize::html($booking_arr['to_address']).')';
		$to = $booking_arr['traveling'] == 'from' ? $booking_arr['to_location'] . ' ('.pjSanitize::html($booking_arr['to_address']).')' : $booking_arr['from_location'] . ' ('.pjSanitize::html($booking_arr['from_address']).')';
		$distance = @$booking_arr['distance'] . ($option_arr['o_mileage'] == 'km' ? 'km' : ($booking_arr['distance'] == 1 ? 'mile' : __('front_miles', true)));
		$duration = @$booking_arr['duration'] . ' ' . __('front_minutes', true);
		$return_duration = @$booking_arr['return_duration'] . ' ' . __('front_minutes', true);
				
		$cancelURL = PJ_INSTALL_URL . 'index.php?controller=pjFrontEnd&action=pjActionCancel&id='.@$booking_arr['id'].'&hash='.sha1(@$booking_arr['id'].@$booking_arr['created'].$salt);
		$cancelURL = '<a href="'.$cancelURL.'">'.$cancelURL.'</a>';
		$search = array(
			'{Title}', '{FirstName}', '{LastName}', '{Email}', '{Password}', '{Phone}', '{Country}', '{City}', '{State}', '{Zip}', '{Address}','{Company}', 
			'{Airline}', '{FlightNumber}', '{ArrivalTime}', '{Terminal}',
			'{CCType}', '{CCNum}', '{CCExp}','{CCSec}', '{PaymentMethod}', 
			'{UniqueID}', '{DateTime}', '{ReturnDateTime}', '{From}', '{To}', '{Line}', '{ReturnLine}',
			'{Passengers}','{Distance}','{Duration}','{ReturnDuration}',
			'{SubTotal}', '{Tax}', '{Total}', '{Deposit}', '{Notes}',
			'{CancelURL}', '{VoucherCode}', '{Discount}');
		$replace = array(
			$title, $first_name, $last_name, $email, $password, $phone, $country, $city, $state, $zip, $address, pjSanitize::clean(@$booking_arr['c_company']),
			pjSanitize::clean(@$booking_arr['c_airline_company']), pjSanitize::clean(@$booking_arr['c_flight_number']), $flight_time, $booking_arr['c_terminal'],
			@$booking_arr['cc_type'], @$booking_arr['cc_num'], (@$booking_arr['payment_method'] == 'creditcard' ? @$booking_arr['cc_exp_month'] . '-' . @$booking_arr['cc_exp_year'] : NULL), @$booking_arr['cc_code'], @$booking_arr['payment_method'], 
			@$booking_arr['uuid'], $booking_date, $return_date, $from, $to, @$booking_arr['line'], @$booking_arr['return_line'],
			@$booking_arr['passengers'],$distance,$duration, $return_duration,
			@$sub_total, @$tax, @$total, @$deposit, @$booking_arr['c_notes'],
			$cancelURL, $voucher_code, $voucher_discount);

		return compact('search', 'replace');
	}
	
	public function getClientTokens($option_arr, $client, $salt, $locale_id)
	{
	    $name_titles = __('personal_titles', true, false);
	    
	    $first_name = NULL;
	    $last_name = NULL;
	    $phone = NULL;
	    $email = NULL;
	    $password = NULL;
	    $title = NULL;
	    
	    $client_arr = pjClientModel::factory()
	    ->select("t1.*, t2.content AS country_title")
	    ->join('pjMultiLang', "t2.model='pjBaseCountry' AND t2.foreign_id=t1.country_id AND t2.field='name' AND t2.locale='".$locale_id."'", 'left outer')
	    ->find($client['id'])
	    ->getData();
	    if (!empty($client_arr))
	    {
	        $country = $client_arr['country_title'];
	        $title = !empty($client['title']) ? $name_titles[$client_arr['title']] : NULL;
	        if((int) $client_arr['foreign_id'] > 0)
	        {
	            $user = pjAuthUserModel::factory()->find($client_arr['foreign_id'])->getData();
	            if(!empty($user))
	            {
	                $phone = pjSanitize::clean($user['phone']);
	                $email = pjSanitize::clean($user['email']);
	                $password = pjSanitize::clean($user['password']);
	                $name_arr = pjUtil::splitName($user['name']);
	                $first_name = $name_arr[0];
	                $last_name = $name_arr[1];
	            }
	        }
	    }
	    
	    $search = array('{Title}', '{FirstName}', '{LastName}', '{Email}', '{Password}', '{Phone}');
	    $replace = array($title, $first_name, $last_name, $email, $password, $phone);
	    
	    return compact('search', 'replace');
	}
	
	public static function pjActionGetSubjectMessage($notification, $locale_id, $calendar_id)
	{
	    $field = $notification['variant'] . '_tokens_' . $notification['recipient'];
	    $field = str_replace('confirmation', 'confirm', $field);
	    $pjMultiLangModel = pjMultiLangModel::factory();
	    $lang_message = $pjMultiLangModel
	    ->reset()
	    ->select('t1.*')
	    ->where('t1.foreign_id', $calendar_id)
	    ->where('t1.model','pjOption')
	    ->where('t1.locale', $locale_id)
	    ->where('t1.field', $field)
	    ->limit(0, 1)
	    ->findAll()
	    ->getData();
	    $field = $notification['variant'] . '_subject_' . $notification['recipient'];
	    $field = str_replace('confirmation', 'confirm', $field);
	    $lang_subject = $pjMultiLangModel
	    ->reset()
	    ->select('t1.*')
	    ->where('t1.foreign_id',  $calendar_id)
	    ->where('t1.model','pjOption')
	    ->where('t1.locale', $locale_id)
	    ->where('t1.field', $field)
	    ->limit(0, 1)
	    ->findAll()
	    ->getData();
	    return compact('lang_message', 'lang_subject');
	}
	
	public static function pjActionGetSmsMessage($notification, $locale_id, $calendar_id)
	{
	    $field = $notification['variant'] . '_sms_' . $notification['recipient'];
	    $field = str_replace('confirmation', 'confirm', $field);
	    $pjMultiLangModel = pjMultiLangModel::factory();
	    $lang_message = $pjMultiLangModel
	    ->reset()
	    ->select('t1.*')
	    ->where('t1.foreign_id', $calendar_id)
	    ->where('t1.model','pjOption')
	    ->where('t1.locale', $locale_id)
	    ->where('t1.field', $field)
	    ->limit(0, 1)
	    ->findAll()
	    ->getData();
	    return compact('lang_message');
	}
	
	public function pjActionAccountSend($option_arr, $client_id, $salt, $opt, $locale_id)
	{
	    $Email = self::getMailer($option_arr);
	    
	    $pjNotificationModel = pjNotificationModel::factory();
	    
	    $notification = $pjNotificationModel->reset()->where('recipient', 'client')->where('transport', 'email')->where('variant', $opt)->findAll()->getDataIndex(0);
	    if((int) $notification['id'] > 0 && $notification['is_active'] == 1)
	    {
	        $data = pjClientModel::factory()->find($client_id)->getData();
	        $tokens = pjAppController::getClientTokens($option_arr, $data, PJ_SALT, $locale_id);
	        $resp = pjAppController::pjActionGetSubjectMessage($notification, $locale_id, $this->getForeignId());
	        $lang_message = $resp['lang_message'];
	        $lang_subject = $resp['lang_subject'];
	        $auth_client = pjAuthUserModel::factory()->find($data['foreign_id'])->getData();
	        if (count($lang_message) === 1 && count($lang_subject) === 1 && !empty($auth_client['email']))
	        {
	            $message = preg_replace('/\[Delivery\].*\[\/Delivery\]/s', '', $lang_message[0]['content']);
	            $message = str_replace($tokens['search'], $tokens['replace'], $message);
	            $Email
	            ->setTo($auth_client['email'])
	            ->setSubject($lang_subject[0]['content'])
	            ->send($message);
	        }
	    }
	}
	
	public function pjActionConfirmSend($option_arr, $booking_arr, $salt, $opt, $locale_id)
	{
	    $pjMultiLangModel = pjMultiLangModel::factory();
	    $pjNotificationModel = pjNotificationModel::factory();
	    
	    $Email = self::getMailer($option_arr);
	    
	    $locale_id = isset($booking_arr['locale_id']) && (int) $booking_arr['locale_id'] > 0 ? (int) $booking_arr['locale_id'] : $this->getLocaleId();
	    $booking_arr['calendar_id'] = $this->getForeignId();
	    
	    $tokens = pjAppController::getTokens($option_arr, $booking_arr, $salt, $locale_id);
	    
	    $admin_email = $this->getAdminEmail();
	    $admin_phone = $this->getAdminPhone();
	    
	    $client_email = NULL;
	    $client_phone = NULL;
	    if((int) $booking_arr['client_id'] > 0)
	    {
	        $client = pjClientModel::factory()->find($booking_arr['client_id'])->getData();
	        if (!empty($client))
	        {
	            if((int) $client['foreign_id'] > 0)
	            {
	                $user = pjAuthUserModel::factory()->find($client['foreign_id'])->getData();
	                if(!empty($user['email']))
	                {
	                    $client_email = $user['email'];
	                }
	                if(!empty($user['phone']))
	                {
	                    $client_phone = $user['phone'];
	                }
	            }
	        }
	    }
	    
	    /*Email sent to Client*/
	    if($client_email != NULL)
	    {
	        $notification = $pjNotificationModel->reset()->where('recipient', 'client')->where('transport', 'email')->where('variant', $opt)->findAll()->getDataIndex(0);
	        if((int) $notification['id'] > 0 && $notification['is_active'] == 1)
	        {
	            $resp = pjAppController::pjActionGetSubjectMessage($notification, $locale_id, $booking_arr['calendar_id']);
	            $lang_message = $resp['lang_message'];
	            $lang_subject = $resp['lang_subject'];
	            if (count($lang_message) === 1 && count($lang_subject) === 1 && !empty($lang_subject[0]['content']))
	            {
	                $subject = str_replace($tokens['search'], $tokens['replace'], $lang_subject[0]['content']);
	                $message = str_replace($tokens['search'], $tokens['replace'], $lang_message[0]['content']);
	                $Email
	                ->setTo($client_email)
	                ->setSubject(stripslashes($subject))
	                ->send(stripslashes($message));
	            }
	        }
	    }
	    
	    /*Email sent to Admin*/
	    $notification = $pjNotificationModel->reset()->where('recipient', 'admin')->where('transport', 'email')->where('variant', $opt)->findAll()->getDataIndex(0);
	    
	    if((int) $notification['id'] > 0 && $notification['is_active'] == 1)
	    {
	        $resp = pjAppController::pjActionGetSubjectMessage($notification, $locale_id, $booking_arr['calendar_id']);
	        $lang_message = $resp['lang_message'];
	        $lang_subject = $resp['lang_subject'];
	        if (count($lang_message) === 1 && count($lang_subject) === 1 && !empty($lang_subject[0]['content']))
	        {
	            $subject = str_replace($tokens['search'], $tokens['replace'], $lang_subject[0]['content']);
	            $message = str_replace($tokens['search'], $tokens['replace'], $lang_message[0]['content']);
	            
	            $Email
	            ->setTo($admin_email)
	            ->setSubject(stripslashes($subject))
	            ->send(stripslashes($message));
	        }
	    }
	    
	    /*SMS sent to client*/
	    if($client_phone != NULL)
	    {
	        $notification = $pjNotificationModel->reset()->where('recipient', 'client')->where('transport', 'sms')->where('variant', $opt)->findAll()->getDataIndex(0);
	        if((int) $notification['id'] > 0 && $notification['is_active'] == 1)
	        {
	            $resp = pjAppController::pjActionGetSmsMessage($notification, $locale_id, $booking_arr['calendar_id']);
	            $lang_message = $resp['lang_message'];
	            if (count($lang_message) === 1)
	            {
	                $message = str_replace($tokens['search'], $tokens['replace'], $lang_message[0]['content']);
	                $params = array(
	                    'text' => stripslashes($message),
	                    'type' => 'unicode',
	                    'key' => md5($option_arr['private_key'] . PJ_SALT)
	                );
	                $params['number'] = $client_phone;
	                pjBaseSms::init($params)->pjActionSend();
	            }
	        }
	    }
	    
	    /*SMS sent to admin*/
	    if(!empty($admin_phone))
	    {
	        $notification = $pjNotificationModel->reset()->where('recipient', 'admin')->where('transport', 'sms')->where('variant', $opt)->findAll()->getDataIndex(0);
	        if((int) $notification['id'] > 0 && $notification['is_active'] == 1)
	        {
	            $resp = pjAppController::pjActionGetSmsMessage($notification, $locale_id, $booking_arr['calendar_id']);
	            $lang_message = $resp['lang_message'];
	            if (count($lang_message) === 1)
	            {
	                $message = str_replace($tokens['search'], $tokens['replace'], $lang_message[0]['content']);
	                $params = array(
	                    'text' => stripslashes($message),
	                    'type' => 'unicode',
	                    'key' => md5($option_arr['private_key'] . PJ_SALT)
	                );
	                $params['number'] = $admin_phone;
	                pjBaseSms::init($params)->pjActionSend();
	            }
	        }
	    }
	}
}
?>