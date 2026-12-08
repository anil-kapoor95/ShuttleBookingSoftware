<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
class pjFrontPublic extends pjFront
{
	public function __construct()
	{
		parent::__construct();
		
		$this->setAjax(true);
		
		$this->setLayout('pjActionEmpty');
	}
	public function pjActionSearch()
	{
		$this->setAjax(true);
	
		if ($this->isXHR() || $this->_get->check('_escaped_fragment_'))
		{
		    if($this->_post->check('sbs_search'))
			{
			    /* validate and whitelist the search; nothing else from the browser reaches the session */
			    $raw = $this->_post->raw();
			    $S = array('sbs_search' => 1);
			    $S['traveling'] = (isset($raw['traveling']) && $raw['traveling'] === 'to') ? 'to' : 'from';
			    $S['location_id'] = isset($raw['location_id']) ? (int) $raw['location_id'] : 0;
			    $S['dropoff_id'] = isset($raw['dropoff_id']) ? (int) $raw['dropoff_id'] : 0;
			    $S['distance'] = isset($raw['distance']) ? max(0, (int) $raw['distance']) : 0;
			    $pax = isset($raw['passengers']) ? trim((string) $raw['passengers']) : '';
			    if (!preg_match('/^\d{1,3}$/', $pax) || (int) $pax < 1)
			    {
			        self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => __('front_err_passengers', true)));
			    }
			    $S['passengers'] = (int) $pax;
			    if ($S['location_id'] <= 0 || $S['dropoff_id'] <= 0 || $S['location_id'] == $S['dropoff_id'])
			    {
			        self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => __('front_err_search_invalid', true)));
			    }
			    $booking_date = $this->strictDate(isset($raw['booking_date']) ? $raw['booking_date'] : '');
			    if ($booking_date === false)
			    {
			        self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => __('front_err_date_invalid', true)));
			    }
			    if ($booking_date < date('Y-m-d', strtotime('-1 day')))
			    {
			        self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => __('front_err_date_past', true)));
			    }
			    $S['booking_date'] = trim($raw['booking_date']);
			    if (isset($raw['has_return']))
			    {
			        $return_date = $this->strictDate(isset($raw['return_date']) ? $raw['return_date'] : '');
			        if ($return_date === false)
			        {
			            self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => __('front_err_date_invalid', true)));
			        }
			        if ($booking_date > $return_date)
			        {
			            self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => __('front_invalid_date_msg', true)));
			        }
			        $S['has_return'] = 1;
			        $S['return_date'] = trim($raw['return_date']);
			    }
				if($this->_is('search'))
				{
					$this->_unset('search');
				}
				$this->_set("search", $S);
				/* a new search starts a new booking: no customer details or voucher from an earlier attempt are carried over */
				$this->_unset('voucher');
				$this->_unset('voucher_flash');
				if (isset($_SESSION[$this->defaultForm]))
				{
					unset($_SESSION[$this->defaultForm]);
				}
				foreach(array('line_id', 'time', 'duration', 'return_line_id', 'return_time', 'return_duration') as $sbs_key)
				{
					if($this->_is($sbs_key))
					{
						$this->_unset($sbs_key);
					}
				}
				pjAppController::jsonResponse(array('status' => 'OK', 'code' => 200));
			}else{
				$pjLocationModel = pjLocationModel::factory();
				$da_arr = $pjLocationModel
					->select("t1.*, t2.content as title, t3.content as address")
					->join('pjMultiLang', "t2.model='pjLocation' AND t2.foreign_id=t1.id AND t2.field='title' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
					->join('pjMultiLang', "t3.model='pjLocation' AND t3.foreign_id=t1.id AND t3.field='address' AND t3.locale='".$this->getLocaleId()."'", 'left outer')
					->where('t1.type', 'DA')
					->where("(t1.id IN(SELECT `TL`.`location_id` FROM `".pjLineModel::factory()->getTable()."` AS `TL`))")
					->where('t1.status', 'T')
					->orderBy("title ASC")
					->findAll()->getData();
				
				$location_id = NULL;
				if(!empty($da_arr))
				{
					$location_id = $da_arr[0]['id'];
				}
				if(isset($_SESSION[$this->defaultStore]['search']) && isset($_SESSION[$this->defaultStore]['search']['location_id']) && (int) $_SESSION[$this->defaultStore]['search']['location_id'] > 0)
				{
					$location_id = (int) $_SESSION[$this->defaultStore]['search']['location_id'];
				}
				if($location_id != NULL)
				{
					$location_id_arr = pjLineDetailModel::factory()
						->select("DISTINCT t1.location_id")
						->where("(t1.line_id IN(SELECT `TL`.id FROM `".pjLineModel::factory()->getTable()."` AS `TL` WHERE `TL`.location_id='".$location_id."'))")
						->findAll()
						->getDataPair(null, 'location_id');
					if(!empty($location_id_arr))
					{
						$pd_arr = pjLocationModel::factory()
							->join('pjMultiLang', "t2.model='pjLocation' AND t2.foreign_id=t1.id AND t2.field='title' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
							->join('pjMultiLang', "t3.model='pjLocation' AND t3.foreign_id=t1.id AND t3.field='address' AND t3.locale='".$this->getLocaleId()."'", 'left outer')
							->select("t1.*, t2.content as title, t3.content as address")
							->whereIn('t1.id', $location_id_arr)
							->where('t1.type', 'PD')
							->where('t1.status', 'T')
							->orderBy("title ASC")
							->findAll()->getData();
						$this->set('pd_arr', $pd_arr);
					}
				}
				
				$this->set('da_arr', $da_arr);
			}
		}
	}
	public function pjActionLines()
	{
		if($this->isXHR())
		{
			if (isset($_SESSION[$this->defaultStore]) &&
					count($_SESSION[$this->defaultStore]) > 0 &&
					isset($_SESSION[$this->defaultStore]['search']))
			{
				$SEARCH = $this->_get('search');
				
				$location_id = $SEARCH['location_id'];
				$dropoff_id = $SEARCH['dropoff_id'];
				$traveling = $SEARCH['traveling'];
				$passengers = $SEARCH['passengers'];
				
				$line_arr = pjLineModel::factory()
					->select("t1.*, t2.content as title, t3.content as description")
					->join('pjMultiLang', "t2.model='pjLine' AND t2.foreign_id=t1.id AND t2.field='title' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
					->join('pjMultiLang', "t3.model='pjLine' AND t3.foreign_id=t1.id AND t3.field='description' AND t3.locale='".$this->getLocaleId()."'", 'left outer')
					->where("t1.location_id", $location_id)
					->where("t1.seats >=", $passengers)
					->where("(t1.id IN(SELECT `TLD`.line_id FROM `".pjLineDetailModel::factory()->getTable()."` AS `TLD` WHERE `TLD`.`location_id`='".$dropoff_id."'))")
					->findAll()
					->getData();
				
				$pjBookingModel = pjBookingModel::factory();
				if(isset($SEARCH['has_return']) && !empty($SEARCH['return_date']))
				{
					$return_book_time_arr = array();
					$temp_return_line_id_arr = array();
					$return_line_arr = $line_arr;
					$booking_date = pjDateTime::formatDate($SEARCH['return_date'], $this->option_arr['o_date_format']);
					foreach($return_line_arr as $k => $v)
					{
						$line_id = $v['id'];
						$result = $this->pjActionGetLineDetails($line_id, $location_id, $dropoff_id, $traveling == 'from' ? 'to' : 'from', $booking_date);
						$v['line_detail_arr'] = $result['line_detail_arr'];
						$v['timetable_arr'] = $result['timetable_arr'];
						$v['price_arr'] = $this->calcPrices($line_id, $dropoff_id, $traveling == 'from' ? 'to' : 'from', $passengers, $this->option_arr);
						if(!empty($v['timetable_arr']))
						{
							$return_line_arr[$k] = $v;
						}else{
							unset($return_line_arr[$k]);
						}
						$temp_return_line_id_arr[] = $line_id;
					}
					if(!empty($temp_return_line_id_arr))
					{
						$return_booked_arr = $pjBookingModel
							->where("t1.location_id", $location_id)
							->where("t1.dropoff_id", $dropoff_id)
							->where("t1.status <>", 'cancelled')
							->where("( (t1.line_id IN(".join(',', $temp_return_line_id_arr).") AND t1.booking_date='".$booking_date."') OR (t1.return_line_id IN(".join(',', $temp_return_line_id_arr).") AND t1.return_date='".$booking_date."'))")
							->findAll()
							->getData();
						foreach($return_booked_arr as $k => $v)
						{
							$return_book_time_arr[$v['line_id']][date("H:i", strtotime($v['booking_time']))] += $v['passengers'];
							if(!empty($v['return_time']))
							{
								$return_book_time_arr[$v['return_line_id']][date("H:i", strtotime($v['return_time']))] += $v['passengers'];
							}
						}
					}
					$this->set('return_line_arr', $return_line_arr);
					$this->set('return_book_time_arr', $return_book_time_arr);
				}
				
				$book_time_arr = array();
				$temp_line_id_arr = array();
				$booking_date = pjDateTime::formatDate($SEARCH['booking_date'], $this->option_arr['o_date_format']);
				foreach($line_arr as $k => $v)
				{
					$line_id = $v['id'];
					$result = $this->pjActionGetLineDetails($line_id, $location_id, $dropoff_id, $traveling, $booking_date);
					$v['price_arr'] = $this->calcPrices($line_id, $dropoff_id, $traveling, $passengers, $this->option_arr);
					$v['line_detail_arr'] = $result['line_detail_arr'];
					$v['timetable_arr'] = $result['timetable_arr'];
					if(!empty($v['timetable_arr']))
					{
						$line_arr[$k] = $v;
					}else{
						unset($line_arr[$k]);
					}
					$temp_line_id_arr[] = $line_id;
				}
				if(!empty($temp_line_id_arr))
				{
					$booked_arr = $pjBookingModel
						->reset()
						->where("t1.location_id", $location_id)
						->where("t1.dropoff_id", $dropoff_id)
						->where("t1.status <>", 'cancelled')
						->where("( (t1.line_id IN(".join(',', $temp_line_id_arr).") AND t1.booking_date='".$booking_date."') OR (t1.return_line_id IN(".join(',', $temp_line_id_arr).") AND t1.return_date='".$booking_date."'))")
						->findAll()
						->getData();
					
					foreach($booked_arr as $k => $v)
					{
						$book_time_arr[$v['line_id']][date("H:i", strtotime($v['booking_time']))] += $v['passengers'];
						if(!empty($v['return_time']))
						{
							$book_time_arr[$v['return_line_id']][date("H:i", strtotime($v['return_time']))] += $v['passengers'];
						}
					}
				} 
				
				$pjLocationModel = pjLocationModel::factory();
				$from_location = $pjLocationModel
					->join('pjMultiLang', "t2.model='pjLocation' AND t2.foreign_id=t1.id AND t2.field='title' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
					->select("t1.*, t2.content as title")
					->find($location_id)
					->getData();
				$to_location = $pjLocationModel
					->reset()
					->join('pjMultiLang', "t2.model='pjLocation' AND t2.foreign_id=t1.id AND t2.field='title' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
					->select("t1.*, t2.content as title")
					->find($dropoff_id)
					->getData();
				
				$this->set('line_arr', $line_arr);
				$this->set('book_time_arr', $book_time_arr);
				$this->set('from_location', $from_location);
				$this->set('to_location', $to_location);
			}else{
				self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => ''));
			}				
		}
	}
	
	public function pjActionCheckout()
	{
		if($this->isXHR())
		{
			if (isset($_SESSION[$this->defaultStore]) &&
					count($_SESSION[$this->defaultStore]) > 0 &&
					isset($_SESSION[$this->defaultStore]['search']) && isset($_SESSION[$this->defaultStore]['search']['location_id']) && 
					isset($_SESSION[$this->defaultStore]['line_id']))
			{
				if($this->_post->check('sbs_checkout'))
				{
				    if ((int) $this->option_arr['o_bf_include_captcha'] === 3 && $this->option_arr['o_captcha_type_front'] == 'system' && ((isset($_SESSION[$this->defaultCaptcha . '_tries']) && (int) $_SESSION[$this->defaultCaptcha . '_tries'] >= 10) || !$this->_post->check('captcha') || ($this->_post->check('captcha') && $this->_post->isEmpty('captcha')) ||
				        !pjCaptcha::validate($this->_post->toString('captcha'), $_SESSION[$this->defaultCaptcha]) ))
					{
						$_SESSION[$this->defaultCaptcha . '_tries'] = (isset($_SESSION[$this->defaultCaptcha . '_tries']) ? (int) $_SESSION[$this->defaultCaptcha . '_tries'] : 0) + 1;
						pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 110, 'text' => __('front_incorrect_captcha', true)));
					}
					
					/* server-side validation of the details form (the browser check can be bypassed) */
					$F = $this->_post->raw();
					$req = array('c_title' => 'title', 'c_fname' => 'fname', 'c_lname' => 'lname', 'c_phone' => 'phone', 'c_email' => 'email',
						'c_company' => 'company', 'c_address' => 'address', 'c_city' => 'city', 'c_state' => 'state', 'c_zip' => 'zip',
						'c_country' => 'country', 'c_airline_company' => 'airline_company', 'c_flight_number' => 'flight_number',
						'c_flight_time' => 'flight_time', 'c_terminal' => 'terminal', 'c_notes' => 'notes');
					$bad = false;
					foreach ($req as $fk => $ok)
					{
						if (isset($F[$fk]) && !is_array($F[$fk]))
						{
							$F[$fk] = pjAppController::cleanText($F[$fk]);
							if (strlen($F[$fk]) > ($fk == 'c_notes' ? 2000 : 255))
							{
								$bad = true;
							}
						}
						elseif (isset($F[$fk]))
						{
							$bad = true;
						}
						if (isset($this->option_arr['o_bf_include_' . $ok]) && (int) $this->option_arr['o_bf_include_' . $ok] === 3 && (!isset($F[$fk]) || $F[$fk] === ''))
						{
							$bad = true;
						}
					}
					if (!empty($F['c_email']) && !filter_var($F['c_email'], FILTER_VALIDATE_EMAIL))
					{
						$bad = true;
					}
					if (!empty($F['c_phone']) && !pjAppController::isValidPhone($F['c_phone']))
					{
						$bad = true;
					}
					if (empty($F['terms']))
					{
						$bad = true;
					}
					if (empty($F['payment_method']) || !is_string($F['payment_method']))
					{
						$bad = true;
					}
					else
					{
						$titles = pjObject::getPlugin('pjPayments') !== NULL ? pjPayments::getPaymentTitles($this->getForeignId(), $this->getLocaleId()) : __('payment_methods', true);
						if (is_array($titles) && !empty($titles) && !isset($titles[$F['payment_method']]))
						{
							$bad = true;
						}
					}
					if ($bad)
					{
						pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 122, 'text' => __('front_err_checkout', true)));
					}
					$_SESSION[$this->defaultForm] = $F;
					
					// the e-mail is known now: the voucher must still be valid for this customer
					$v_code = $this->_get('voucher');
					if ($v_code)
					{
						$v_sum = $this->calcSummary($_SESSION[$this->defaultStore], $_SESSION[$this->defaultStore]['search'], $v_code, $this->_post->toString('c_email'));
						if ($v_sum['voucher_status'] != 'OK')
						{
							$this->_unset('voucher');
							pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 121, 'text' => $v_sum['voucher_msg']));
						}
					}
						
					pjAppController::jsonResponse(array('status' => 'OK', 'code' => 200));
				}else{
					/* the captcha is drawn again for this visit: an answer kept from an earlier visit would never match it */
					if (isset($_SESSION[$this->defaultForm]['captcha']))
					{
						unset($_SESSION[$this->defaultForm]['captcha']);
					}
					$this->pjActionLineDetails();
					
					$country_arr = pjBaseCountryModel::factory()
					->select('t1.*, t2.content AS country_title')
					->join('pjMultiLang', "t2.model='pjBaseCountry' AND t2.foreign_id=t1.id AND t2.field='name' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
					->where('t1.status', 'T')
					->orderBy('`country_title` ASC')
					->findAll()
					->getData();
						
					$this->set('country_arr', $country_arr);
					
					$bank_account = pjMultiLangModel::factory()
					->select('t1.content')
					->where('t1.model','pjOption')
					->where('t1.locale', $this->getLocaleId())
					->where('t1.field', 'o_bank_account')
					->limit(1)
					->findAll()->getDataIndex(0);
					$this->set('bank_account', $bank_account['content']);
					
					if(pjObject::getPlugin('pjPayments') !== NULL)
					{
					    $this->set('payment_option_arr', pjPaymentOptionModel::factory()->getOptions($this->getForeignId()));
					    $this->set('payment_titles', pjPayments::getPaymentTitles($this->getForeignId(), $this->getLocaleId()));
					}else{
					    $this->set('payment_titles', __('payment_methods', true));
					}
				}
			}else{
				pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => ''));
			}
		}
	}
	public function pjActionGetDropoffs()
	{
		if($this->isXHR())
		{
			if($this->_get->toInt('location_id') > 0)
			{
			    $location_id = $this->_get->toInt('location_id');
			
				$location_id_arr = pjLineDetailModel::factory()
					->select("DISTINCT t1.location_id")
					->where("(t1.line_id IN(SELECT `TL`.id FROM `".pjLineModel::factory()->getTable()."` AS `TL` WHERE `TL`.location_id='".$location_id."'))")
					->findAll()
					->getDataPair(null, 'location_id');
				if(!empty($location_id_arr))
				{
					$pd_arr = pjLocationModel::factory()
						->join('pjMultiLang', "t2.model='pjLocation' AND t2.foreign_id=t1.id AND t2.field='title' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
						->join('pjMultiLang', "t3.model='pjLocation' AND t3.foreign_id=t1.id AND t3.field='address' AND t3.locale='".$this->getLocaleId()."'", 'left outer')
						->select("t1.*, t2.content as title, t3.content as address")
						->whereIn('t1.id', $location_id_arr)
						->where('t1.type', 'PD')
						->where('t1.status', 'T')
						->orderBy("title ASC")
						->findAll()->getData();
					$this->set('pd_arr', $pd_arr);
				}
			}
		}
	}
	
	
	public function pjActionPreview()
	{
		if($this->isXHR())
		{
			if (isset($_SESSION[$this->defaultStore]) &&
					count($_SESSION[$this->defaultStore]) > 0 &&
					isset($_SESSION[$this->defaultStore]['search']) && isset($_SESSION[$this->defaultStore]['search']['location_id']) && 
					isset($_SESSION[$this->defaultStore]['line_id']) && isset($_SESSION[$this->defaultForm]))
			{
				$this->pjActionLineDetails();
				
				$country_arr = pjBaseCountryModel::factory()
				->select('t1.*, t2.content AS country_title')
				->join('pjMultiLang', "t2.model='pjBaseCountry' AND t2.foreign_id=t1.id AND t2.field='name' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
				->find($_SESSION[$this->defaultForm]['c_country'])
				->getData();
				
				$this->set('country_arr', $country_arr);
				
				$bank_account = pjMultiLangModel::factory()
				->select('t1.content')
				->where('t1.model','pjOption')
				->where('t1.locale', $this->getLocaleId())
				->where('t1.field', 'o_bank_account')
				->limit(1)
				->findAll()->getDataIndex(0);
				$this->set('bank_account', $bank_account['content']);
				
				if(pjObject::getPlugin('pjPayments') !== NULL)
				{
				    $this->set('payment_option_arr', pjPaymentOptionModel::factory()->getOptions($this->getForeignId()));
				    $this->set('payment_titles', pjPayments::getPaymentTitles($this->getForeignId(), $this->getLocaleId()));
				}else{
				    $this->set('payment_titles', __('payment_methods', true));
				}
			}else{
				pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => ''));
			}
		}
	}
	
	public function pjActionGetPaymentForm()
	{
		if ($this->isXHR())
		{
			$booking_id = $this->_get->toInt('booking_id');
			$arr = pjBookingModel::factory()->find($booking_id)->getData();
			/* only the visitor who just made the booking may open its payment form, and only while it is unpaid and not cancelled */
			if(empty($arr) || empty($_SESSION[$this->defaultStore . '_own'][$booking_id]) || $arr['status'] == 'cancelled'
				|| pjBookingPaymentModel::factory()->where('t1.booking_id', $booking_id)->where('t1.payment_type', 'online')->where('t1.status', 'paid')->findCount()->getData() > 0)
			{
				self::jsonResponse(array('status' => 'ERR', 'code' => 119, 'text' => __('front_err_selection', true)));
			}
	
			if(pjObject::getPlugin('pjPayments') !== NULL)
			{
			    $pjPlugin = pjPayments::getPluginName($arr['payment_method']);
			    if(pjObject::getPlugin($pjPlugin) !== NULL)
			    {
			        $client = pjClientModel::factory()
			        ->select("t1.*, t2.email as c_email, t2.name as c_name, t2.phone as c_phone")
			        ->join('pjAuthUser', "t1.foreign_id=t2.id", 'left outer')
			        ->find($arr['client_id'])->getData();
			        
			        $this->set('params', $pjPlugin::getFormParams(array('payment_method' => $arr['payment_method']), array(
			            'locale_id'	 => $this->getLocaleId(),
			            'return_url'	=> $this->option_arr['o_thankyou_page'],
			            'id'			=> $arr['id'],
			            'foreign_id'	=> $this->getForeignId(),
			            'uuid'		  => $arr['uuid'],
			            'name'		  => @$client['c_name'],
			            'email'		 => @$client['c_email'],
			            'phone'		 => @$client['c_phone'],
			            'amount'		=> $arr['deposit'],
			            'cancel_hash'   => sha1($arr['uuid'].strtotime($arr['created']).PJ_SALT),
			            'currency_code' => $this->option_arr['o_currency'],
			        )));
			    }
			    
			    if ($arr['payment_method'] == 'bank')
			    {
			        $bank_account = pjMultiLangModel::factory()
			        ->select('t1.content')
			        ->where('t1.model','pjOption')
			        ->where('t1.locale', $this->getLocaleId())
			        ->where('t1.field', 'o_bank_account')
			        ->limit(1)
			        ->findAll()->getDataIndex(0);
			        $this->set('bank_account', $bank_account['content']);
			    }
			}
			
			$this->set('arr', $arr);
			$this->set('get', $this->_get->raw());
		}
	}
	
	/**
	 * E-mail of the customer, when already known (checkout form or logged in client): used for the per-customer limit.
	 */
	private function getVoucherEmail()
	{
		if (isset($_SESSION[$this->defaultForm]['c_email']) && trim($_SESSION[$this->defaultForm]['c_email']) !== '')
		{
			return $_SESSION[$this->defaultForm]['c_email'];
		}
		return NULL;
	}
	
	private function voucherSessionReady()
	{
		return isset($_SESSION[$this->defaultStore]) && count($_SESSION[$this->defaultStore]) > 0 &&
			isset($_SESSION[$this->defaultStore]['search']) && isset($_SESSION[$this->defaultStore]['search']['location_id']) &&
			isset($_SESSION[$this->defaultStore]['line_id']);
	}
	
	/**
	 * Apply a voucher code to the current booking (POST code). The code is only kept in the session
	 * if the server-side validation passes; prices are always calculated again on the server.
	 */
	public function pjActionApplyVoucher()
	{
		$this->setAjax(true);
		
		if ($this->isXHR())
		{
			if (!$this->voucherSessionReady())
			{
				pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => ''));
			}
			$code = pjVoucherModel::normalize($this->_post->toString('code'));
			if ($code === '')
			{
				pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 121, 'text' => pjVoucherModel::message('empty')));
			}
			if (!pjVoucherModel::isValidFormat($code))
			{
				pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 121, 'text' => pjVoucherModel::message('invalid')));
			}
			$applied = $this->_get('voucher');
			if ($applied && $applied === $code)
			{
				pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 121, 'text' => pjVoucherModel::message('applied')));
			}
			$STORE = $_SESSION[$this->defaultStore];
			$SEARCH = $STORE['search'];
			$email = $this->getVoucherEmail();
			if ($email === NULL && $this->_post->toString('email') !== '')
			{
				$email = $this->_post->toString('email');
			}
			$summary = $this->calcSummary($STORE, $SEARCH, $code, $email);
			if ($summary['voucher_status'] != 'OK')
			{
				pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 121, 'text' => $summary['voucher_msg']));
			}
			$this->_set('voucher', $summary['voucher_code']);
			pjAppController::jsonResponse(array(
				'status' => 'OK',
				'code' => 200,
				'text' => __('front_voucher_applied', true),
				'saved' => str_replace('%s', pjCurrency::formatPrice($summary['discount']), __('front_voucher_saved', true))
			));
		}
		exit;
	}
	
	public function pjActionRemoveVoucher()
	{
		$this->setAjax(true);
		
		if ($this->isXHR())
		{
			if (!$this->voucherSessionReady())
			{
				pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => ''));
			}
			$this->_unset('voucher');
			pjAppController::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => __('front_voucher_removed', true)));
		}
		exit;
	}
	
	/**
	 * The voucher box + price summary, re-rendered after the voucher is applied or removed.
	 */
	public function pjActionVoucherPanel()
	{
		if ($this->isXHR())
		{
			if ($this->voucherSessionReady())
			{
				$this->pjActionLineDetails();
			}else{
				pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => ''));
			}
		}
	}
	
	private function pjActionLineDetails()
	{
		$SEARCH = $this->_get('search');
		$STORE = $_SESSION[$this->defaultStore];
		$location_id = $SEARCH['location_id'];
		$dropoff_id = $SEARCH['dropoff_id'];
		$traveling = $SEARCH['traveling'];
		$passengers = $SEARCH['passengers'];
		$line_id = $STORE['line_id'];
			
		$pjLocationModel = pjLocationModel::factory();
		$from_location = $pjLocationModel
		->join('pjMultiLang', "t2.model='pjLocation' AND t2.foreign_id=t1.id AND t2.field='title' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
		->select("t1.*, t2.content as title")
		->find($location_id)
		->getData();
		$to_location = $pjLocationModel
		->reset()
		->join('pjMultiLang', "t2.model='pjLocation' AND t2.foreign_id=t1.id AND t2.field='title' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
		->select("t1.*, t2.content as title")
		->find($dropoff_id)
		->getData();
			
		$pjLineModel = pjLineModel::factory();
		$line_arr = $pjLineModel
		->join('pjMultiLang', "t2.model='pjLine' AND t2.foreign_id=t1.id AND t2.field='title' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
		->select("t1.*, t2.content as title")
		->find($line_id)
		->getData();
		$this->set('line_arr', $line_arr);
		
		$price_arr = $this->calcPrices($line_id, $dropoff_id, $traveling, $passengers, $this->option_arr);
		$this->set('price_arr', $price_arr);
			
		$pjLineDetailModel = pjLineDetailModel::factory();
		$line_detail_arr = $pjLineDetailModel->where('t1.line_id', $line_id)->where('t1.location_id', $dropoff_id)->findAll()->getDataIndex(0);
		if(isset($SEARCH['has_return']))
		{
			$return_line_id = $STORE['return_line_id'];
			$return_line_detail_arr = $pjLineDetailModel->reset()->where('t1.line_id', $return_line_id)->where('t1.location_id', $dropoff_id)->findAll()->getDataIndex(0);
			$this->set('return_line_detail_arr', $return_line_detail_arr);
		
			$return_line_arr = $pjLineModel
			->reset()
			->join('pjMultiLang', "t2.model='pjLine' AND t2.foreign_id=t1.id AND t2.field='title' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
			->select("t1.*, t2.content as title")
			->find($STORE['return_line_id'])
			->getData();
			$this->set('return_line_arr', $return_line_arr);
		
			$return_price_arr = $this->calcPrices($STORE['return_line_id'], $dropoff_id, $traveling == 'from' ? 'to' : 'from', $passengers, $this->option_arr);
			$this->set('return_price_arr', $return_price_arr);
		}
			
		// price with the voucher (validated on the server every time this is shown)
		$v_code = $this->_get('voucher');
		$v_code = $v_code ? $v_code : NULL;
		$v_email = $this->getVoucherEmail();
		$summary = $this->calcSummary($STORE, $SEARCH, $v_code, $v_email);
		$v_notice = NULL;
		if ($v_code !== NULL && $summary['voucher_status'] != 'OK')
		{
			// the applied voucher is not valid any more (date, vehicle, amount ... changed): drop it and say why
			$this->_unset('voucher');
			$v_notice = $summary['voucher_msg'];
			$summary = $this->calcSummary($STORE, $SEARCH, NULL, $v_email);
		}
		if (!empty($_SESSION[$this->defaultStore]['voucher_flash']))
		{
			$v_notice = $_SESSION[$this->defaultStore]['voucher_flash'];
			unset($_SESSION[$this->defaultStore]['voucher_flash']);
		}
		$this->set('summary', $summary);
		$this->set('voucher_notice', $v_notice);
		$this->set('voucher_active', pjVoucherModel::hasActive() || $summary['voucher_status'] == 'OK');
		
		$this->set('from_location', $from_location);
		$this->set('to_location', $to_location);
		$this->set('line_detail_arr', $line_detail_arr);
			
	}
}
?>