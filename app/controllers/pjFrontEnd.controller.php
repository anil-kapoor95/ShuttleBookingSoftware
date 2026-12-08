<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
class pjFrontEnd extends pjFront
{
    public function __construct()
    {
        parent::__construct();
        $this->setAjax(true);
        $this->setLayout('pjActionEmpty');
    }

	public function pjActionLoad()
	{
		$this->setAjax(false);
		header("Cache-Control: no-cache, no-store, must-revalidate");
		header("Pragma: no-cache");
		$this->setLayout('pjActionFront');
		
		$_terms_conditions = pjMultiLangModel::factory()->select('t1.*')
			->where('t1.model','pjOption')
			->where('t1.locale', $this->getLocaleId())
			->where('t1.field', 'o_terms')
			->limit(0, 1)
			->findAll()->getData();
		$terms_conditions = '';
		if(!empty($_terms_conditions))
		{
			$terms_conditions = $_terms_conditions[0]['content'];
		}
		$this->set('terms_conditions', $terms_conditions);
		
		mt_srand();
		$index = mt_rand(1, 9999);
		$theme = $this->_get->check('theme') ? $this->_get->toString('theme') : $this->option_arr['o_theme'];
		if (!in_array($theme, array('theme1', 'theme2', 'theme3', 'theme4', 'theme5', 'theme6', 'theme7', 'theme8', 'theme9', 'theme10', 'theme11')))
		{
			// an unknown theme in the Install Code falls back to the theme selected in the admin panel
			$theme = $this->option_arr['o_theme'];
		}
		$this->set('index', $index);
		$this->set('theme', $theme);
		
		ob_start();
		header("Content-Type: text/javascript; charset=utf-8");
	}
	
	public function pjActionLoadCss()
	{
	    $dm = new pjDependencyManager(PJ_INSTALL_PATH, PJ_THIRD_PARTY_PATH);
	    $dm->load(PJ_CONFIG_PATH . 'dependencies.php')->resolve();
	    
	    $theme = $this->option_arr['o_theme'];
	    $fonts = $this->option_arr['o_theme'];
	    if($this->_get->check('theme') && in_array($this->_get->toString('theme'), array('theme1', 'theme2', 'theme3', 'theme4', 'theme5', 'theme6', 'theme7', 'theme8', 'theme9', 'theme10', 'theme11')))
	    {
	        $theme = $this->_get->toString('theme');
	        $fonts = $this->_get->toString('theme');
	    }
		$arr = array(
				array('file' => 'bootstrap-datetimepicker.min.css', 'path' => $dm->getPath('pj_bootstrap_datetimepicker')),
				array('file' => "$fonts.css", 'path' => PJ_CSS_PATH . "fonts/"),
				array('file' => 'style.css', 'path' => PJ_CSS_PATH),
				array('file' => "$theme.css", 'path' => PJ_CSS_PATH . "themes/"),
				array('file' => 'transitions.css', 'path' => PJ_CSS_PATH)
		);
		header("Content-Type: text/css; charset=utf-8");
		header("Cache-Control: no-cache, no-store, must-revalidate");
		header("Pragma: no-cache");
		$theme11_design = '';
		if($theme == 'theme11')
		{
			$theme11_design = pjTheme11::buildCss($this->option_arr);
			echo pjTheme11::fontImport($this->option_arr);
		}
		foreach ($arr as $item)
		{
			ob_start();
			@readfile($item['path'] . $item['file']);
			$string = ob_get_contents();
			ob_end_clean();
				
			if ($string !== FALSE)
			{
				echo str_replace(
						array('../fonts/glyphicons', "pjWrapper"),
						array(
								PJ_INSTALL_URL . PJ_FRAMEWORK_LIBS_PATH . 'pj/fonts/glyphicons',
								"pjWrapperShuttleBooking_" . $theme
						),
						$string
				) . "\n";
			}
		}
		if($theme11_design != '')
		{
			echo str_replace("pjWrapper", "pjWrapperShuttleBooking_" . $theme, $theme11_design) . "\n";
		}
		exit;
	}
	
	public function pjActionCaptcha()
	{
	    $this->setAjax(true);
	    
	    header("Cache-Control: max-age=3600, private");
	    $rand = $this->_get->toInt('rand') ?: rand(1, 9999);
	    $patterns = 'app/web/img/button.png';
	    if(!empty($this->option_arr['o_captcha_background_front']) && $this->option_arr['o_captcha_background_front'] != 'plain')
	    {
	        $patterns = PJ_INSTALL_PATH . $this->getConstant('pjBase', 'PLUGIN_IMG_PATH') . 'captcha_patterns/' . $this->option_arr['o_captcha_background_front'];
	    }
	    $_SESSION[$this->defaultCaptcha . '_tries'] = 0;
	    $Captcha = new pjCaptcha(PJ_INSTALL_PATH . $this->getConstant('pjBase', 'PLUGIN_WEB_PATH') . 'obj/arialbd.ttf', $this->defaultCaptcha, (int) $this->option_arr['o_captcha_length_front']);
	    $Captcha->setImage($patterns)->setMode($this->option_arr['o_captcha_mode_front'])->init($rand);
	    exit;
	}
	
	public function pjActionCheckCaptcha()
	{
	    $this->setAjax(true);
	    $tries = isset($_SESSION[$this->defaultCaptcha . '_tries']) ? (int) $_SESSION[$this->defaultCaptcha . '_tries'] : 0;
	    if ($tries >= 10 || !$this->_get->check('captcha') || !$this->_get->toString('captcha') || !isset($_SESSION[$this->defaultCaptcha]) || strtoupper($this->_get->toString('captcha')) != $_SESSION[$this->defaultCaptcha]){
	        $_SESSION[$this->defaultCaptcha . '_tries'] = $tries + 1;
	        echo 'false';
	    }else{
	        echo 'true';
	    }
	    exit;
	}
	
	public function pjActionCheckReCaptcha()
	{
	    $this->setAjax(true);
	    $verifyResponse = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$this->option_arr['o_captcha_secret_key_front'].'&response='.$this->_get->toString('recaptcha'));
	    $responseData = json_decode($verifyResponse);
	    echo $responseData->success ? 'true': 'false';
	    exit;
	}
	
	public function pjActionSetTime()
	{
		if($this->isXHR())
		{
			$SEARCH = isset($_SESSION[$this->defaultStore]['search']) ? $_SESSION[$this->defaultStore]['search'] : NULL;
			$is_return = $this->_get->toInt('is_return') == 1;
			$slot = $SEARCH ? $this->validateSlot($SEARCH, $this->_get->toInt('line_id'), $this->_get->toString('time'), $is_return) : false;
			if($slot === false)
			{
				/* the vehicle / time is not bookable for this search (tampered, past, full or too small): forget it */
				foreach($is_return ? array('return_line_id', 'return_time', 'return_duration') : array('line_id', 'time', 'duration') as $k)
				{
					if($this->_is($k))
					{
						$this->_unset($k);
					}
				}
				pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 119, 'text' => __('front_err_selection', true)));
			}
			$pre = $is_return ? 'return_' : '';
			/* another vehicle or time than before: details that depend on the trip (flight arrival time) and the one-time captcha / payment choice are dropped; personal details stay */
			if ($this->_is($pre . 'line_id') && ($this->_get($pre . 'line_id') != $this->_get->toInt('line_id') || $this->_get($pre . 'time') != $this->_get->toString('time')) && isset($_SESSION[$this->defaultForm]) && is_array($_SESSION[$this->defaultForm]))
			{
				foreach (array('c_flight_time', 'captcha', 'terms', 'payment_method') as $stale)
				{
					unset($_SESSION[$this->defaultForm][$stale]);
				}
			}
			$this->_set($pre . 'line_id', $this->_get->toInt('line_id'));
			$this->_set($pre . 'time', $this->_get->toString('time'));
			$this->_set($pre . 'duration', $slot['duration']);
			$time = date($this->option_arr['o_time_format'], strtotime($slot['time']) + ($slot['duration'] * 60));
			$text = __('front_arriving_in_msg', true);
			$text = str_replace("{LOC}", htmlspecialchars($this->_get->toString('destination'), ENT_QUOTES, 'UTF-8'), $text);
			$text = str_replace("{TIME}", $time, $text);
			pjAppController::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => $text));
		}
	}
	public function pjActionCheckTime()
	{
		if($this->isXHR())
		{
			$status = 'OK';
			$code = 200;
			$text = '';
			$SEARCH = $_SESSION[$this->defaultStore]['search'];
			if(!$this->_is('line_id') || !$this->_is('time'))
			{
				$code = 101;
				$status = 'ERR';
				$text = __('front_select_time_msg', true);
				pjAppController::jsonResponse(array('status' => $status, 'code' => $code, 'text' => $text));
			}
			if(isset($SEARCH['has_return']) && (!$this->_is('return_line_id') || !$this->_is('return_time')))
			{
				$code = 102;
				$status = 'ERR';
				$text = __('front_select_return_time_msg', true);
				pjAppController::jsonResponse(array('status' => $status, 'code' => $code, 'text' => $text));
			}
			if($this->validateSlot($SEARCH, $this->_get('line_id'), $this->_get('time'), false) === false
				|| (isset($SEARCH['has_return']) && $this->validateSlot($SEARCH, $this->_get('return_line_id'), $this->_get('return_time'), true) === false))
			{
				pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 119, 'text' => __('front_err_selection', true)));
			}
			if($this->_is('line_id') && $this->_is('time') && isset($SEARCH['has_return']) && $this->_is('return_line_id') && $this->_is('return_time'))
			{
				if($SEARCH['booking_date'] == $SEARCH['return_date'])
				{
					if(strtotime($this->_get('time')) >= strtotime($this->_get('return_time')))
					{
						pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => __('front_invalid_time_msg', true)));
					}
				}
			}
			pjAppController::jsonResponse(array('status' => $status, 'code' => $code, 'text' => $text));
		}
	}
	public function pjActionCheckLogin()
	{
		if($this->isXHR())
		{
		    if($this->_post->check('lbs_login'))
		    {
		        $data = array();
		        $data['login_email'] = $this->_post->toString('login_email');
		        $data['login_password'] = $this->_post->toString('login_password');
		        $response = pjFrontClient::init($data)->doClientLogin();
		        $code = (int) $response['code'];
		        $login_err = __('plugin_base_login_err', true);
		        $text = '';
		        if(isset($login_err[$code]))
		        {
		            if($code == 5)
		            {
		                $text = sprintf($login_err[$code], (int)$this->option_arr['o_failed_login_lock_after']);
		            }else{
		                $text = $login_err[$code];
		            }
		        }
		        
		        if($response['status'] == 'OK')
		        {
		            $client = $this->session->getData($this->defaultFrontClient);
		            
		            $name_arr = pjUtil::splitName($client['name']);
		            
		            $_SESSION[$this->defaultForm]['c_email'] = $client['email'];
		            $_SESSION[$this->defaultForm]['c_password'] = $client['password'];
		            $_SESSION[$this->defaultForm]['c_fname'] = $name_arr[0];
		            $_SESSION[$this->defaultForm]['c_lname'] = $name_arr[1];
		            $_SESSION[$this->defaultForm]['c_phone'] = $client['phone'];
		            
		            $_SESSION[$this->defaultForm]['c_company'] = $client['company'];
		            $_SESSION[$this->defaultForm]['c_address'] = $client['address'];
		            $_SESSION[$this->defaultForm]['c_city'] = $client['city'];
		            $_SESSION[$this->defaultForm]['c_state'] = $client['state'];
		            $_SESSION[$this->defaultForm]['c_zip'] = $client['zip'];
		            $_SESSION[$this->defaultForm]['c_country'] = $client['country_id'];
		        }
		        
		        pjAppController::jsonResponse(array('status' => $response['status'], 'code' => $code, 'text' => $text));
		    }else{
		        pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => ''));
		    }
		}
	}
	public function pjActionSendPassword()
	{
	    $this->setAjax(true);
	    
	    if ($this->isXHR())
	    {
	        $params = array();
	        $params['locale_id'] = $this->getLocaleId();
	        $params['email'] = $this->_post->toString('email');
	        $resp = pjFrontClient::init($params)->doSendPassword();
	        pjAppController::jsonResponse($resp);
	    }
	    exit;
	}
	public function pjActionLogout()
	{
		if($this->isXHR())
		{
			if(isset($_SESSION[$this->defaultFrontClient]))
			{
				unset($_SESSION[$this->defaultFrontClient]);
			}
			pjAppController::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => ''));
		}
	}
	
	public function pjActionSaveBooking()
	{
		if ($this->isXHR())
		{
			if (!$this->_post->check('sbs_preview') || !isset($_SESSION[$this->defaultForm]) || empty($_SESSION[$this->defaultForm]) || !isset($_SESSION[$this->defaultStore]) || empty($_SESSION[$this->defaultStore]))
			{
				self::jsonResponse(array('status' => 'ERR', 'code' => 109));
			}
			
			if($this->option_arr['o_captcha_type_front'] == 'system')
			{
			    if ((int) $this->option_arr['o_bf_include_captcha'] === 3 && (!isset($_SESSION[$this->defaultForm]['captcha']) ||
			        !pjCaptcha::validate($_SESSION[$this->defaultForm]['captcha'], $_SESSION[$this->defaultCaptcha]) ))
			    {
			        pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 110, 'text' => __('front_incorrect_captcha', true)));
			    }
			}
			
			$STORE = @$_SESSION[$this->defaultStore];
			$SEARCH = @$_SESSION[$this->defaultStore]['search'];
			$FORM = @$_SESSION[$this->defaultForm];
	
			if(empty($SEARCH) || !isset($STORE['line_id']) || !isset($STORE['time'])
				|| ($slot = $this->validateSlot($SEARCH, $STORE['line_id'], $STORE['time'], false)) === false
				|| (isset($SEARCH['has_return']) && (!isset($STORE['return_line_id']) || !isset($STORE['return_time']) || ($rslot = $this->validateSlot($SEARCH, $STORE['return_line_id'], $STORE['return_time'], true)) === false)))
			{
				self::jsonResponse(array('status' => 'ERR', 'code' => 119, 'text' => __('front_err_selection', true)));
			}
			/* durations always come from the database */
			$STORE['duration'] = $slot['duration'];
			if(isset($rslot))
			{
				$STORE['return_duration'] = $rslot['duration'];
			}
			/* only customer / payment fields of the form are stored in the booking (never status, total, uuid ...) */
			foreach(array_keys($FORM) as $fk)
			{
				if(!preg_match('/^(c_|cc_)/', $fk) && $fk !== 'payment_method')
				{
					unset($FORM[$fk]);
				}
			}
			foreach(array('c_fname','c_lname','c_title','c_company','c_address','c_city','c_state','c_zip','c_email','c_phone','c_notes') as $ck)
			{
				if(isset($FORM[$ck]))
				{
					$FORM[$ck] = pjAppController::cleanText($FORM[$ck]);
				}
			}
			$passengers = !empty($SEARCH['passengers']) ? $SEARCH['passengers'] : 0;
			$distance = !empty($SEARCH['distance']) ? $SEARCH['distance'] : 0;
			
			$data = array();
			/* Client section */
			$is_new_client = false;
			$update_client = false;
			$pjClientModel = pjClientModel::factory();
			$data['client_id'] = ':NULL';
			if($this->isFrontLogged())
			{
			    $cnt = $pjClientModel->where('t1.foreign_id', $this->getClientId())->findCount()->getData();
			    if($cnt == 0)
			    {
			        $is_new_client = true;
			    }else{
			        $update_client = true;
			    }
			}else{
			    $is_new_client = true;
			}
			if($is_new_client == true)
			{
			    $client_by_email = pjFrontClient::init(array('email' => $FORM['c_email']))->getClientByEmail();
			    
			    if($client_by_email == false)
			    {
			        $client_data['email'] = isset($FORM['c_email']) ? $FORM['c_email'] : ':NULL';
			        $client_data['password'] = isset($FORM['c_password']) ? $FORM['c_password'] : pjUtil::getRandomPassword(6);
			        $client_data['email'] = isset($FORM['c_email']) ? $FORM['c_email'] : ':NULL';
			        $client_data['title'] = isset($FORM['c_title']) ? $FORM['c_title'] : ':NULL';
			        $client_data['fname'] = isset($FORM['c_fname']) ? $FORM['c_fname'] : ':NULL';
			        $client_data['lname'] = isset($FORM['c_lname']) ? $FORM['c_lname'] : ':NULL';
			        $client_data['phone'] = isset($FORM['c_phone']) ? $FORM['c_phone'] : ':NULL';
			        $client_data['company'] = isset($FORM['c_company']) ? $FORM['c_company'] : ':NULL';
			        $client_data['address'] = isset($FORM['c_address']) ? $FORM['c_address'] : ':NULL';
			        $client_data['city'] = isset($FORM['c_city']) ? $FORM['c_city'] : ':NULL';
			        $client_data['state'] = isset($FORM['c_state']) ? $FORM['c_state'] : ':NULL';
			        $client_data['zip'] = isset($FORM['c_zip']) ? $FORM['c_zip'] : ':NULL';
			        $client_data['country_id'] = isset($FORM['c_country']) ? $FORM['c_country'] : ':NULL';
			        $client_data['status'] = 'T';
			        $response = pjFrontClient::init($client_data)->createClient();
			        if(isset($response['client_id']) && (int) $response['client_id'] > 0)
			        {
			            $data['client_id'] = $response['client_id'];
			        }
			    }else{
			        $update_client = true;
			    }
			}else{
			    $client = $pjClientModel->reset()->where('foreign_id', $this->getClientId())->findAll()->getDataIndex(0);
			    $data['client_id'] = $client['id'];
			}
			if($update_client == true)
			{
			    $c_data = array();
			    $auth_data = array();
			    if(isset($FORM['c_address']))
			    {
			        $c_data['c_address'] = $FORM['c_address'];
			    }
			    if(isset($FORM['c_country']))
			    {
			        $c_data['country_id'] = $FORM['c_country'];
			    }
			    if(isset($FORM['c_state']))
			    {
			        $c_data['c_state'] = $FORM['c_state'];
			    }
			    if(isset($FORM['c_city']))
			    {
			        $c_data['c_city'] = $FORM['c_city'];
			    }
			    if(isset($FORM['c_zip']))
			    {
			        $c_data['c_zip'] = $FORM['c_zip'];
			    }
			    if(isset($FORM['c_title']))
			    {
			        $c_data['c_title'] = $FORM['c_title'];
			    }
			    if(isset($FORM['c_company']))
			    {
			        $c_data['c_company'] = $FORM['c_company'];
			    }
			    
			    $name_arr = array();
			    if(isset($FORM['c_fname']) && !empty($FORM['c_fname']))
			    {
			        $name_arr[] = $FORM['c_fname'];
			    }
			    if(isset($FORM['c_lname']) && !empty($FORM['c_lname']))
			    {
			        $name_arr[] = $FORM['c_lname'];
			    }
			    $auth_data['name'] = join(" ", $name_arr);
			    if(isset($FORM['c_email']))
			    {
			        $auth_data['email'] = $FORM['c_email'];
			    }
			    if(isset($FORM['c_phone']))
			    {
			        $auth_data['phone'] = $FORM['c_phone'];
			    }
			    $foreign_id = $this->getClientId();
			    if(isset($client_by_email))
			    {
			        $foreign_id = $client_by_email['id'];
			    }
			    if(!empty($auth_data))
			    {
			        pjAuthUserModel::factory()->set('id', $foreign_id)->modify($auth_data);
			    }
			    $pjClientModel->reset()->where('foreign_id', $foreign_id)->limit(1)->modifyAll($c_data);
			    $client = $pjClientModel->reset()->where('foreign_id', $foreign_id)->findAll()->getDataIndex(0);
			    pjFrontClient::init(array('id' => $foreign_id))->setClientSession();
			    $data['client_id'] = $client['id'];
			}
			/* End client section */
			
			$data['uuid'] = pjUtil::uuid();
			$data['line_id'] = $STORE['line_id'];
			$data['traveling'] = $SEARCH['traveling'];
			$data['distance'] = $distance;
			$data['passengers'] = $passengers;
			$data['location_id'] = $SEARCH['location_id'];
			$data['dropoff_id'] = $SEARCH['dropoff_id'];
			$data['booking_date'] = pjDateTime::formatDate($SEARCH['booking_date'], $this->option_arr['o_date_format']);
			$data['booking_time'] = $STORE['time'];
			$data['duration'] = $STORE['duration'];
			
			if(isset($SEARCH['has_return']))
			{
				$data['has_return'] = 'T';
				$data['return_date'] = pjDateTime::formatDate($SEARCH['return_date'], $this->option_arr['o_date_format']);
				$data['return_time'] = $STORE['return_time'];
				$data['return_line_id'] = $STORE['return_line_id'];
				$data['return_duration'] = $STORE['return_duration'];
			}else{
				$data['has_return'] = ':NULL';
				$data['return_date'] = ':NULL';
				$data['return_time'] = ':NULL';
				$data['return_line_id'] = ':NULL';
				$data['return_duration'] = ':NULL';
			}
			
			// Voucher + prices: everything from here until commit is one transaction, the voucher row is locked
			// so two customers can not take the last use at the same time.
			$pjBookingModel = pjBookingModel::factory();
			$voucher_code = !empty($STORE['voucher']) ? $STORE['voucher'] : NULL;
			$transaction = false;
			if ($voucher_code !== NULL)
			{
				$v_row = pjVoucherModel::factory()->where('t1.code', pjVoucherModel::normalize($voucher_code))->limit(1)->findAll()->getDataIndex(0);
				if ($v_row)
				{
					$pjBookingModel->begin();
					$transaction = true;
					$pjBookingModel->prepare("SELECT id FROM `" . pjVoucherModel::factory()->getTable() . "` WHERE id = " . (int) $v_row['id'] . " FOR UPDATE")->exec();
				}
			}
			$summary = $this->calcSummary($STORE, $SEARCH, $voucher_code, isset($FORM['c_email']) ? $FORM['c_email'] : NULL);
			if ($voucher_code !== NULL && $summary['voucher_status'] != 'OK')
			{
				if ($transaction) { $pjBookingModel->rollback(); }
				$this->_unset('voucher');
				$_SESSION[$this->defaultStore]['voucher_flash'] = $summary['voucher_msg'];
				pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 121, 'text' => $summary['voucher_msg']));
			}
			$sub_total = $summary['sub_total'];
			$discount = $summary['discount'];
			$tax = $summary['tax'];
			$total = $summary['total'];
			$deposit = $summary['deposit'];
			
			$data['ip'] = pjUtil::getClientIp();
			$data['status'] = $this->option_arr['o_booking_status'];
			$data['created'] = date('Y-m-d H:i:s');
			
			$data['sub_total'] = $sub_total;
			$data['discount'] = $discount;
			$data['voucher_id'] = $summary['voucher_id'] > 0 ? $summary['voucher_id'] : ':NULL';
			$data['voucher_code'] = $summary['voucher_code'] !== NULL ? $summary['voucher_code'] : ':NULL';
			$data['tax'] = $tax;
			$data['total'] = $total;
			$data['deposit'] = $deposit;
			
			$data['c_flight_time'] = isset($FORM['c_flight_time']) ? date("H:i:s", strtotime($FORM['c_flight_time'])) : ':NULL';
			
			$payment = ':NULL';
			if(isset($FORM['payment_method']))
			{
				if (isset($FORM['payment_method'])){
					$payment = $FORM['payment_method'];
				}
			}
			
			$id = $pjBookingModel->setAttributes(array_merge($FORM, $data))->insert()->getInsertId();
			if ($id !== false && (int) $id > 0 && $summary['voucher_id'] > 0)
			{
				$ok = pjVoucherUsageModel::factory()->setAttributes(array(
					'voucher_id' => $summary['voucher_id'],
					'booking_id' => $id,
					'voucher_code' => $summary['voucher_code'],
					'discount_type' => $summary['voucher']['type'],
					'discount_value' => $summary['voucher']['discount'],
					'discount_amount' => $discount,
					'subtotal_before' => $sub_total,
					'currency' => $this->option_arr['o_currency'],
					'client_email' => isset($FORM['c_email']) ? strtolower(trim($FORM['c_email'])) : ':NULL',
					'ip' => pjUtil::getClientIp(),
					'created' => date('Y-m-d H:i:s')
				))->insert()->getInsertId();
				if ($ok === false || (int) $ok <= 0)
				{
					$id = false;
				}
			}
			if ($transaction)
			{
				if ($id !== false && (int) $id > 0) { $pjBookingModel->commit(); } else { $pjBookingModel->rollback(); }
			}
			if ($id !== false && (int) $id > 0)
			{
				$arr = pjBookingModel::factory()
					->join('pjMultiLang', "t2.model='pjLocation' AND t2.foreign_id=t1.location_id AND t2.field='title' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
					->join('pjMultiLang', "t3.model='pjLocation' AND t3.foreign_id=t1.dropoff_id AND t3.field='title' AND t3.locale='".$this->getLocaleId()."'", 'left outer')
					->join('pjMultiLang', "t4.model='pjLine' AND t4.foreign_id=t1.line_id AND t4.field='title' AND t4.locale='".$this->getLocaleId()."'", 'left outer')
					->join('pjMultiLang', "t5.model='pjLine' AND t5.foreign_id=t1.return_line_id AND t5.field='title' AND t5.locale='".$this->getLocaleId()."'", 'left outer')
					->join('pjClient', "t6.id=t1.client_id", 'left outer')
					->join('pjMultiLang', "t7.model='pjCountry' AND t7.foreign_id=t6.country_id AND t7.field='name' AND t7.locale='".$this->getLocaleId()."'", 'left outer')
					->join('pjMultiLang', "t8.model='pjLocation' AND t8.foreign_id=t1.location_id AND t8.field='address' AND t8.locale='".$this->getLocaleId()."'", 'left outer')
					->join('pjMultiLang', "t9.model='pjLocation' AND t9.foreign_id=t1.dropoff_id AND t9.field='address' AND t9.locale='".$this->getLocaleId()."'", 'left outer')
					->select("t1.*, t2.content as from_location, t3.content as to_location, t4.content as line, t5.content as return_line,
								t7.content as country, t8.content as from_address, t9.content as to_address,
								t6.company, t6.address, t6.city, t6.state, t6.zip")
					->find($id)
					->getData();
	
				$pdata = array();
				$pdata['booking_id'] = $id;
				$pdata['payment_method'] = $payment;
				$pdata['payment_type'] = 'online';
				$pdata['amount'] = $arr['deposit'];
				$pdata['status'] = 'notpaid';
				if ((float) $arr['deposit'] <= 0)
				{
					// fully covered by a voucher: nothing to pay online
					$pdata['status'] = 'paid';
					$pdata['payment_method'] = 'cash';
					$payment = 'cash';
				}
				pjBookingPaymentModel::factory()->setAttributes($pdata)->insert();
	
				pjAppController::pjActionConfirmSend($this->option_arr, $arr, PJ_SALT, 'confirmation', $this->getLocaleId());
	
				unset($_SESSION[$this->defaultStore]);
				unset($_SESSION[$this->defaultForm]);
				unset($_SESSION[$this->defaultCaptcha]);
					
				$_SESSION[$this->defaultStore . '_own'][(int) $id] = 1;
				$json = array('code' => 200, 'text' => '', 'booking_id' => $id, 'payment' => $payment);
				pjAppController::jsonResponse($json);
			}else {
				pjAppController::jsonResponse(array('code' => 'ERR', 'code' => 119));
			}
		}
	}
	
	public function pjActionConfirm()
	{
	    $this->setAjax(true);
	    
	    if (pjObject::getPlugin('pjPayments') === NULL)
	    {
	        $this->log('pjPayments plugin not installed');
	        exit;
	    }
	    
	    $pjPayments = new pjPayments();
	    $post = $this->_post->raw();
	    $get = $this->_get->raw();
	    $request = array();
	    if(isset($get['payment_method']))
	    {
	        $request = $get;
	    }
	    if(isset($post['payment_method']))
	    {
	        $request = $post;
	    }
	    if($pjPlugin = $pjPayments->getPaymentPlugin($request))
	    {
	        if($uuid = $this->requestAction(array('controller' => $pjPlugin, 'action' => 'pjActionGetCustom', 'params' => $request), array('return')))
	        {
	            $pjBookingModel = pjBookingModel::factory();
	            
    			$booking_arr = $pjBookingModel
    			->join('pjMultiLang', "t2.model='pjLocation' AND t2.foreign_id=t1.location_id AND t2.field='title' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
    			->join('pjMultiLang', "t3.model='pjLocation' AND t3.foreign_id=t1.dropoff_id AND t3.field='title' AND t3.locale='".$this->getLocaleId()."'", 'left outer')
    			->join('pjMultiLang', "t4.model='pjLine' AND t4.foreign_id=t1.line_id AND t4.field='title' AND t4.locale='".$this->getLocaleId()."'", 'left outer')
    			->join('pjMultiLang', "t5.model='pjLine' AND t5.foreign_id=t1.return_line_id AND t5.field='title' AND t5.locale='".$this->getLocaleId()."'", 'left outer')
    			->join('pjClient', "t6.id=t1.client_id", 'left outer')
    			->join('pjMultiLang', "t7.model='pjCountry' AND t7.foreign_id=t6.country_id AND t7.field='name' AND t7.locale='".$this->getLocaleId()."'", 'left outer')
    			->join('pjMultiLang', "t8.model='pjLocation' AND t8.foreign_id=t1.location_id AND t8.field='address' AND t8.locale='".$this->getLocaleId()."'", 'left outer')
    			->join('pjMultiLang', "t9.model='pjLocation' AND t9.foreign_id=t1.dropoff_id AND t9.field='address' AND t9.locale='".$this->getLocaleId()."'", 'left outer')
    			->select("t1.*, t2.content as from_location, t3.content as to_location, t4.content as line, t5.content as return_line,
								t7.content as country, t8.content as from_address, t9.content as to_address,
								t6.company, t6.address, t6.city, t6.state, t6.zip")
				->where('t1.uuid', $uuid)
				->limit(1)
				->findAll()->getDataIndex(0);
    			
    			if (!empty($booking_arr))
    			{
    			    /* duplicate protection: a booking that is already paid is never processed, e-mailed or cancelled again
    			       (browser refresh/back on the gateway return, repeated notifications) */
    			    $paid_arr = pjBookingPaymentModel::factory()
    			        ->where('t1.booking_id', $booking_arr['id'])
    			        ->where('t1.payment_type', 'online')
    			        ->where('t1.status', 'paid')
    			        ->limit(1)
    			        ->findAll()->getDataIndex(0);
    			    if (!empty($paid_arr))
    			    {
    			        $this->log("Payments | {$pjPlugin} plugin<br>Booking is already paid, notification ignored. UUID: {$uuid}");
    			        echo $this->option_arr['o_thankyou_page'];
    			        exit;
    			    }
    			    if ($booking_arr['status'] == 'cancelled')
    			    {
    			        /* a cancelled booking is never revived by a late gateway return / notification */
    			        $this->log("Payments | {$pjPlugin} plugin<br>Booking is cancelled, notification ignored. UUID: {$uuid}");
    			        echo $this->option_arr['o_thankyou_page'];
    			        exit;
    			    }
    			    $params = array(
    			        'request'		=> $request,
    			        'payment_method' => $request['payment_method'],
    			        'foreign_id'	 => $this->getForeignId(),
    			        'amount'		 => $booking_arr['deposit'],
    			        'txn_id'		 => $booking_arr['txn_id'],
    			        'order_id'	   => $booking_arr['id'],
    			        'cancel_hash'	=> sha1($booking_arr['uuid'].strtotime($booking_arr['created']).PJ_SALT),
    			        'key'			=> md5($this->option_arr['private_key'] . PJ_SALT)
    			    );
    			    $response = $this->requestAction(array('controller' => $pjPlugin, 'action' => 'pjActionConfirm', 'params' => $params), array('return'));
    			    if($response['status'] == 'OK')
    			    {
    			        $this->log("Payments | {$pjPlugin} plugin<br>Order was confirmed. UUID: {$uuid}");
    			        
    			        $pjBookingModel->reset()
    			        ->setAttributes(array('id' => $booking_arr['id']))
    			        ->modify(array('status' => $this->option_arr['o_payment_status'], 'processed_on' => ':NOW()'));
    			        
    			        pjBookingPaymentModel::factory()
    			        ->setAttributes(array('booking_id' => $booking_arr['id'], 'payment_type' => 'online'))
    			        ->modify(array('status' => 'paid'));
    			        
    			        pjAppController::pjActionConfirmSend($this->option_arr, $booking_arr, PJ_SALT, 'payment', $this->getLocaleId());
    			        
    			        echo $this->option_arr['o_thankyou_page'];
    			        exit;
    			    }elseif($response['status'] == 'CANCEL'){
    			        $this->log("Payments | {$pjPlugin} plugin<br>Payment was cancelled. UUID: {$uuid}");
    			        
    			        $pjBookingModel->reset()
    			        ->setAttributes(array('id' => $booking_arr['id']))
    			        ->modify(array('status' => 'cancelled', 'processed_on' => ':NOW()'));
    			        
    			        pjAppController::pjActionConfirmSend($this->option_arr, $booking_arr, PJ_SALT, 'cancel', $this->getLocaleId());
    			        
    			        echo $this->option_arr['o_thankyou_page'];
    			        exit;
    			    }else{
    			        $this->log("Payments | {$pjPlugin} plugin<br>Order confirmation was failed. UUID: {$uuid}");
    			    }
    			    
    			    if(isset($response['redirect']) && $response['redirect'] == true)
    			    {
    			        echo $this->option_arr['o_thankyou_page'];
    			        exit;
    			    }
    			}else{
    			    $this->log("Payments | {$pjPlugin} plugin<br>Booking with UUID {$uuid} not found.");
    			}
    			echo $this->option_arr['o_thankyou_page'];
    			exit;
	        }
	    }
	    echo $this->option_arr['o_thankyou_page'];
	    exit;
	}
	
	public function pjActionCancel()
	{
	    $this->setAjax(false);
	    $this->setLayout('pjActionCancel');
	    
	    $pjBookingModel = pjBookingModel::factory();
	    
	    if (self::isPost() && $this->_post->check('booking_cancel'))
	    {
	        $booking_arr = $pjBookingModel
	        ->join('pjMultiLang', "t2.model='pjLocation' AND t2.foreign_id=t1.location_id AND t2.field='title' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
	        ->join('pjMultiLang', "t3.model='pjLocation' AND t3.foreign_id=t1.dropoff_id AND t3.field='title' AND t3.locale='".$this->getLocaleId()."'", 'left outer')
	        ->join('pjMultiLang', "t4.model='pjLine' AND t4.foreign_id=t1.line_id AND t4.field='title' AND t4.locale='".$this->getLocaleId()."'", 'left outer')
	        ->join('pjMultiLang', "t5.model='pjLine' AND t5.foreign_id=t1.return_line_id AND t5.field='title' AND t5.locale='".$this->getLocaleId()."'", 'left outer')
	        ->join('pjClient', "t6.id=t1.client_id", 'left outer')
	        ->join('pjMultiLang', "t7.model='pjCountry' AND t7.foreign_id=t6.country_id AND t7.field='name' AND t7.locale='".$this->getLocaleId()."'", 'left outer')
	        ->join('pjMultiLang', "t8.model='pjLocation' AND t8.foreign_id=t1.location_id AND t8.field='address' AND t8.locale='".$this->getLocaleId()."'", 'left outer')
	        ->join('pjMultiLang', "t9.model='pjLocation' AND t9.foreign_id=t1.dropoff_id AND t9.field='address' AND t9.locale='".$this->getLocaleId()."'", 'left outer')
	        ->select("t1.*, t2.content as from_location, t3.content as to_location, t4.content as line, t5.content as return_line,
								t7.content as country, t8.content as from_address, t9.content as to_address,
								t6.company, t6.address, t6.city, t6.state, t6.zip")
			->find($this->_post->toInt('id'))
			->getData();
			if (count($booking_arr) > 0 && $this->_post->toString('hash') === sha1($booking_arr['id'] . $booking_arr['created'] . PJ_SALT) && $booking_arr['status'] != 'cancelled')
			{
			    $pjBookingModel
			    ->reset()
			    ->setAttributes(array("id" => $booking_arr['id']))
			    ->modify(array('status' => 'cancelled'));
			    
			    pjAppController::pjActionConfirmSend($this->option_arr, $booking_arr, PJ_SALT, 'cancel', $this->getLocaleId());
			    
			    pjUtil::redirect($_SERVER['PHP_SELF'] . '?controller=pjFrontEnd&action=pjActionCancel&err=200');
			}
	    }else{
	        if ($this->_get->check('hash') && $this->_get->check('id'))
	        {
				$arr = $pjBookingModel
				->join('pjMultiLang', "t2.model='pjLocation' AND t2.foreign_id=t1.location_id AND t2.field='title' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
				->join('pjMultiLang', "t3.model='pjLocation' AND t3.foreign_id=t1.dropoff_id AND t3.field='title' AND t3.locale='".$this->getLocaleId()."'", 'left outer')
				->join('pjMultiLang', "t4.model='pjLine' AND t4.foreign_id=t1.line_id AND t4.field='title' AND t4.locale='".$this->getLocaleId()."'", 'left outer')
				->join('pjMultiLang', "t5.model='pjLine' AND t5.foreign_id=t1.return_line_id AND t5.field='title' AND t5.locale='".$this->getLocaleId()."'", 'left outer')
				->join('pjClient', "t6.id=t1.client_id", 'left outer')
				->join('pjMultiLang', "t7.model='pjCountry' AND t7.foreign_id=t6.country_id AND t7.field='name' AND t7.locale='".$this->getLocaleId()."'", 'left outer')
				->join('pjMultiLang', "t8.model='pjLocation' AND t8.foreign_id=t1.location_id AND t8.field='address' AND t8.locale='".$this->getLocaleId()."'", 'left outer')
				->join('pjMultiLang', "t9.model='pjLocation' AND t9.foreign_id=t1.dropoff_id AND t9.field='address' AND t9.locale='".$this->getLocaleId()."'", 'left outer')
				->select("t1.*, t2.content as from_location, t3.content as to_location, t4.content as line, t5.content as return_line,
								t7.content as country, t8.content as from_address, t9.content as to_address,
								t6.company, t6.address, t6.city, t6.state, t6.zip")
				->find($this->_get->toInt('id'))
				->getData();
				if (count($arr) == 0)
				{
				    $this->set('status', 2);
				}else{
				    if ($arr['status'] == 'cancelled')
				    {
				        $this->set('status', 4);
				    }else{
				        $hash = sha1($arr['id'] . $arr['created'] . PJ_SALT);
				        if ($this->_get->toString('hash') != $hash)
				        {
				            $this->set('status', 3);
				        }else{
				            $client = pjClientModel::factory()
				            ->select("t1.*, t2.content as country_title, t3.name, t3.email, t3.phone")
				            ->join('pjMultiLang', "t2.model='pjBaseCountry' AND t2.foreign_id=t1.country_id AND t2.field='name' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
				            ->join('pjAuthUser', "t3.id=t1.foreign_id", 'left outer')
				            ->find($arr['client_id'])->getData();
				            $this->set('arr', $arr);
				            $this->set('client', $client);
				        }
				    }
				}
	        }else if (!$this->_get->check('err')) {
	            $this->set('status', 1);
	        }
	    }
	}
}
?>