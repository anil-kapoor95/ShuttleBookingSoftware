<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
class pjAdminVouchers extends pjAdmin
{
	/**
	 * Remote validation: is this code free? (GET code, id)
	 */
	public function pjActionCheckCode()
	{
		$this->setAjax(true);
		
		if ($this->isXHR() && pjAuth::factory()->hasAccess())
		{
			$code = pjVoucherModel::normalize($this->_get->toString('code'));
			if ($code === '' || !pjVoucherModel::isValidFormat($code))
			{
				echo 'false';
				exit;
			}
			$pjVoucherModel = pjVoucherModel::factory()->where('t1.code', $code);
			if ($this->_get->toInt('id') > 0)
			{
				$pjVoucherModel->where('t1.id !=', $this->_get->toInt('id'));
			}
			echo $pjVoucherModel->findCount()->getData() == 0 ? 'true' : 'false';
		}
		exit;
	}
	
	/**
	 * Build and validate the row from the posted form. Returns array(data, ok).
	 */
	private function buildData($id = 0)
	{
		$P = $this->_post->raw();
		$data = array();
		$ok = true;
		
		$data['code'] = isset($P['code']) ? pjVoucherModel::normalize($P['code']) : '';
		if (!pjVoucherModel::isValidFormat($data['code']))
		{
			$ok = false;
		} else {
			$pjVoucherModel = pjVoucherModel::factory()->where('t1.code', $data['code']);
			if ($id > 0)
			{
				$pjVoucherModel->where('t1.id !=', $id);
			}
			if ($pjVoucherModel->findCount()->getData() > 0)
			{
				$ok = false;
			}
		}
		$data['type'] = isset($P['type']) && $P['type'] == 'amount' ? 'amount' : 'percent';
		$discount = isset($P['discount']) ? (float) str_replace(',', '.', $P['discount']) : 0;
		$discount = round($discount, 2);
		// after rounding: 0.004 would be saved as 0.00; the column holds at most 9999999.99
		if ($discount <= 0 || $discount > 9999999.99 || ($data['type'] == 'percent' && $discount > 100))
		{
			$ok = false;
			$discount = max(0, min($discount, 9999999.99));
		}
		$data['discount'] = $discount;
		// optional limits (empty = no limit)
		$money = function ($key) use (&$ok, $P) {
			if (!isset($P[$key]) || trim($P[$key]) === '') { return ':NULL'; }
			$n = round((float) str_replace(',', '.', $P[$key]), 2);
			if ($n <= 0 || $n > 9999999.99) { $ok = false; return ':NULL'; }
			return $n;
		};
		$cnt = function ($key) use (&$ok, $P) {
			if (!isset($P[$key]) || trim($P[$key]) === '') { return ':NULL'; }
			if (!ctype_digit(trim($P[$key])) || (int) $P[$key] < 1 || (int) $P[$key] > 99999999) { $ok = false; return ':NULL'; }
			return (int) $P[$key];
		};
		// limits are no longer edited in the admin: keep whatever is stored, new vouchers have none
		foreach (array('min_amount', 'max_discount', 'usage_limit', 'per_customer_limit') as $k)
		{
			if (isset($P[$k]))
			{
				$data[$k] = in_array($k, array('usage_limit', 'per_customer_limit')) ? $cnt($k) : $money($k);
			}
		}
		$data['status'] = isset($P['status']) && $P['status'] == 'F' ? 'F' : 'T';
		
		$valid = isset($P['valid']) && in_array($P['valid'], array('fixed', 'period', 'recurring')) ? $P['valid'] : 'period';
		$data['valid'] = $valid;
		$re_date = '/^\d{4}-\d{2}-\d{2}$/';
		// real calendar dates only (2026-02-31 is not a date)
		$is_date = function ($d) use ($re_date) { return preg_match($re_date, $d) && checkdate((int) substr($d, 5, 2), (int) substr($d, 8, 2), (int) substr($d, 0, 4)); };
		$re_time = '/^\d{2}:\d{2}(:\d{2})?$/';
		$date_from = isset($P['date_from']) ? $P['date_from'] : '';
		$date_to = isset($P['date_to']) ? $P['date_to'] : '';
		$time_from = isset($P['time_from']) ? $P['time_from'] : '';
		$time_to = isset($P['time_to']) ? $P['time_to'] : '';
		if (!preg_match($re_time, $time_from) || !preg_match($re_time, $time_to))
		{
			$ok = false;
			$time_from = '00:00';
			$time_to = '23:59';
		}
		$time_from = substr($time_from, 0, 5) . ':00';
		$time_to = substr($time_to, 0, 5) . ':59';
		switch ($valid)
		{
			case 'fixed':
				if (!$is_date($date_from) || $time_to < $time_from)
				{
					$ok = false;
				}
				$data['date_from'] = $is_date($date_from) ? $date_from : ':NULL';
				$data['date_to'] = $data['date_from'];
				$data['every'] = ':NULL';
				break;
			case 'period':
				if (!$is_date($date_from) || !$is_date($date_to) || strtotime($date_from . ' ' . $time_from) >= strtotime($date_to . ' ' . $time_to))
				{
					$ok = false;
				}
				$data['date_from'] = $is_date($date_from) ? $date_from : ':NULL';
				$data['date_to'] = $is_date($date_to) ? $date_to : ':NULL';
				$data['every'] = ':NULL';
				break;
			case 'recurring':
				$every = isset($P['every']) ? $P['every'] : '';
				if (!in_array($every, pjVoucherModel::$weekdays) || $time_to < $time_from)
				{
					$ok = false;
				}
				$data['date_from'] = ':NULL';
				$data['date_to'] = ':NULL';
				$data['every'] = in_array($every, pjVoucherModel::$weekdays) ? $every : ':NULL';
				break;
		}
		$data['time_from'] = $time_from;
		$data['time_to'] = $time_to;
		return array($data, $ok);
	}
	
	private function saveLines($voucher_id)
	{
		$P = $this->_post->raw();
		$pjVoucherLineModel = pjVoucherLineModel::factory();
		$pjVoucherLineModel->where('voucher_id', $voucher_id)->eraseAll();
		if (isset($P['line_id']) && is_array($P['line_id']) && count($P['line_id']) > 0)
		{
			$pjVoucherLineModel->begin();
			foreach (array_unique($P['line_id']) as $line_id)
			{
				if ((int) $line_id > 0)
				{
					$pjVoucherLineModel->reset()->setAttributes(array('voucher_id' => $voucher_id, 'line_id' => (int) $line_id))->insert();
				}
			}
			$pjVoucherLineModel->commit();
		}
	}
	
	private function formAssets()
	{
		$line_arr = pjLineModel::factory()
			->select('t1.id, t2.content AS name')
			->join('pjMultiLang', "t2.model='pjLine' AND t2.foreign_id=t1.id AND t2.field='title' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
			->orderBy('`name` ASC')->findAll()->getData();
		$this->set('line_arr', $line_arr);
		
		$this->appendCss('css/select2.min.css', PJ_THIRD_PARTY_PATH . 'select2/');
		$this->appendJs('js/select2.full.min.js', PJ_THIRD_PARTY_PATH . 'select2/');
		$this->appendJs('jquery.validate.min.js', PJ_THIRD_PARTY_PATH . 'validate/');
		$this->appendJs('pjAdminVouchers.js');
	}
	
	public function pjActionCreate()
	{
		$P = $this->_post->raw();
		$this->checkLogin();
		
		if (pjAuth::factory()->hasAccess())
		{
			if (isset($P['voucher_create']))
			{
				list($data, $ok) = $this->buildData(0);
				$err = 'AV02';
				if ($ok)
				{
					$data['created'] = date('Y-m-d H:i:s');
					$id = pjVoucherModel::factory()->setAttributes($data)->insert()->getInsertId();
					if ($id !== false && (int) $id > 0)
					{
						$this->saveLines($id);
						$err = 'AV01';
					}
				}
				pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminVouchers&action=pjActionIndex&err=$err");
			} else {
				$this->formAssets();
			}
		} else {
			$this->sendForbidden();
			return;
		}
	}
	
	public function pjActionUpdate()
	{
		$P = $this->_post->raw(); $G = $this->_get->raw();
		$this->checkLogin();
		
		if (pjAuth::factory()->hasAccess())
		{
			if (isset($P['voucher_update']))
			{
				$id = isset($P['id']) ? (int) $P['id'] : 0;
				$arr = pjVoucherModel::factory()->find($id)->getData();
				if (empty($arr))
				{
					pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminVouchers&action=pjActionIndex&err=AV08");
				}
				list($data, $ok) = $this->buildData($id);
				$err = 'AV06';
				if ($ok)
				{
					pjVoucherModel::factory()->where('id', $id)->limit(1)->modifyAll($data);
					$this->saveLines($id);
					$err = 'AV05';
				}
				pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminVouchers&action=pjActionIndex&err=$err");
			} else {
				$arr = pjVoucherModel::factory()->find(isset($G['id']) ? (int) $G['id'] : 0)->getData();
				if (empty($arr))
				{
					pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminVouchers&action=pjActionIndex&err=AV08");
				}
				$this->set('arr', $arr);
				$this->set('vl_arr', pjVoucherLineModel::factory()->where('t1.voucher_id', $arr['id'])->findAll()->getDataPair('line_id', 'line_id'));
				$this->formAssets();
			}
		} else {
			$this->sendForbidden();
			return;
		}
	}
	
	/**
	 * Ids (from $ids) of vouchers that were used in at least one booking. A used voucher is never deleted:
	 * the usage history and the discounts of the bookings refer to it.
	 */
	private function usedVoucherIds($ids)
	{
		$ids = array_values(array_filter(array_map('intval', (array) $ids)));
		if (empty($ids))
		{
			return array();
		}
		$used = pjVoucherUsageModel::factory()->select('DISTINCT t1.voucher_id')->whereIn('t1.voucher_id', $ids)->findAll()->getDataPair(null, 'voucher_id');
		$bookings = pjBookingModel::factory()->select('DISTINCT t1.voucher_id')->whereIn('t1.voucher_id', $ids)->findAll()->getDataPair(null, 'voucher_id');
		return array_unique(array_map('intval', array_merge($used, $bookings)));
	}
	
	public function pjActionDeleteVoucher()
	{
		$G = $this->_get->raw();
		$this->setAjax(true);
		
		if ($this->isXHR() && pjAuth::factory()->hasAccess())
		{
			$response = array();
			$id = isset($G['id']) ? (int) $G['id'] : 0;
			if ($id > 0 && count($this->usedVoucherIds(array($id))) > 0)
			{
				pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 101, 'text' => __('lblVoucherInUse', true)));
			}
			if ($id > 0 && pjVoucherModel::factory()->setAttributes(array('id' => $id))->erase()->getAffectedRows() == 1)
			{
				pjVoucherLineModel::factory()->where('voucher_id', $id)->eraseAll();
				$response['status'] = 'OK';
				$response['code'] = 200;
			} else {
				$response['status'] = 'ERR';
				$response['code'] = 100;
			}
			pjAppController::jsonResponse($response);
		}
		exit;
	}
	
	public function pjActionDeleteVoucherBulk()
	{
		$P = $this->_post->raw();
		$this->setAjax(true);
		
		if ($this->isXHR() && pjAuth::factory()->hasAccess())
		{
			if (isset($P['record']) && is_array($P['record']) && count($P['record']) > 0)
			{
				$record = array_map('intval', $P['record']);
				if (count($this->usedVoucherIds($record)) > 0)
				{
					pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 101, 'text' => __('lblVoucherInUse', true)));
				}
				pjVoucherModel::factory()->whereIn('id', $record)->eraseAll();
				pjVoucherLineModel::factory()->whereIn('voucher_id', $record)->eraseAll();
			}
			pjAppController::jsonResponse(array('status' => 'OK'));
		}
		exit;
	}
	
	public function pjActionStatusVoucher()
	{
		$P = $this->_post->raw();
		$this->setAjax(true);
		
		if ($this->isXHR() && pjAuth::factory()->hasAccess())
		{
			if (isset($P['record']) && is_array($P['record']) && count($P['record']) > 0)
			{
				pjVoucherModel::factory()->whereIn('id', array_map('intval', $P['record']))->modifyAll(array(
					'status' => ":IF(`status`='F','T','F')"
				));
			}
			pjAppController::jsonResponse(array('status' => 'OK'));
		}
		exit;
	}
	
	public function pjActionSaveVoucher()
	{
		$P = $this->_post->raw(); $G = $this->_get->raw();
		$this->setAjax(true);
		
		if ($this->isXHR() && pjAuth::factory()->hasAccess())
		{
			// the grid edits only the status inline
			if (isset($P['column']) && $P['column'] == 'status' && isset($P['value']) && in_array($P['value'], array('T', 'F')))
			{
				pjVoucherModel::factory()->where('id', (int) $G['id'])->limit(1)->modifyAll(array('status' => $P['value']));
			}
			pjAppController::jsonResponse(array('status' => 'OK'));
		}
		exit;
	}
	
	public function pjActionGetVoucher()
	{
		$G = $this->_get->raw();
		$this->setAjax(true);
		
		if ($this->isXHR() && pjAuth::factory()->hasAccess())
		{
			$pjVoucherModel = pjVoucherModel::factory();
			
			if (isset($G['q']) && !empty($G['q']))
			{
				$q = pjObject::escapeString($G['q']);
				$pjVoucherModel->where('t1.code LIKE', "%$q%");
			}
			if (isset($G['status']) && in_array($G['status'], array('T', 'F')))
			{
				$pjVoucherModel->where('t1.status', $G['status']);
			}
			
			$column = 'code';
			$direction = 'ASC';
			$allowed_columns = array('code', 'discount', 'valid', 'status');
			if (isset($G['direction']) && isset($G['column']) && in_array($G['column'], $allowed_columns) && in_array(strtoupper($G['direction']), array('ASC', 'DESC')))
			{
				$column = $G['column'];
				$direction = strtoupper($G['direction']);
			}
			
			$total = $pjVoucherModel->findCount()->getData();
			$rowCount = isset($G['rowCount']) && (int) $G['rowCount'] > 0 ? (int) $G['rowCount'] : 20;
			$pages = ceil($total / $rowCount);
			$page = isset($G['page']) && (int) $G['page'] > 0 ? intval($G['page']) : 1;
			$offset = ((int) $page - 1) * $rowCount;
			if ($page > $pages)
			{
				$page = $pages;
			}
			
			$data = $pjVoucherModel
				->select(sprintf("t1.*,
					((SELECT COUNT(*) FROM `%1\$s` AS TU WHERE TU.voucher_id = t1.id) + (SELECT COUNT(*) FROM `%5\$s` AS TB WHERE TB.voucher_id = t1.id)) AS `in_use`,
					(SELECT GROUP_CONCAT(TL.content SEPARATOR ', ')
						FROM `%2\$s` AS TVF
						INNER JOIN `%3\$s` AS TL ON TL.model='pjLine' AND TL.foreign_id=TVF.line_id AND TL.field='title' AND TL.locale='%4\$d'
						WHERE TVF.voucher_id = t1.id) AS `lines`",
					pjVoucherUsageModel::factory()->getTable(), pjVoucherLineModel::factory()->getTable(), pjMultiLangModel::factory()->getTable(), (int) $this->getLocaleId(), pjBookingModel::factory()->getTable()))
				->orderBy("$column $direction")
				->limit($rowCount, $offset)
				->findAll()
				->getData();
			
			$days = __('days', true);
			foreach ($data as $k => $v)
			{
				$df = $this->option_arr['o_date_format'];
				$data[$k]['discount'] = $v['type'] == 'amount' ? pjCurrency::formatPrice($v['discount']) : (float) $v['discount'] . '%';
				$data[$k]['lines'] = !empty($v['lines']) ? pjSanitize::html($v['lines']) : __('lblVoucherAllLines', true);
				$t1 = substr($v['time_from'], 0, 5);
				$t2 = substr($v['time_to'], 0, 5);
				switch ($v['valid'])
				{
					case 'fixed':
						$data[$k]['valid'] = sprintf('%s, %s - %s', date($df, strtotime($v['date_from'])), $t1, $t2);
						break;
					case 'period':
						$data[$k]['valid'] = sprintf('%s %s - %s %s', date($df, strtotime($v['date_from'])), $t1, date($df, strtotime($v['date_to'])), $t2);
						break;
					case 'recurring':
						$idx = array_search($v['every'], pjVoucherModel::$weekdays);
						$data[$k]['valid'] = sprintf('%s, %s - %s', $idx !== false && isset($days[$idx]) ? $days[$idx] : $v['every'], $t1, $t2);
						break;
				}
			}
			
			pjAppController::jsonResponse(compact('data', 'total', 'pages', 'page', 'rowCount', 'column', 'direction'));
		}
		exit;
	}
	
	public function pjActionIndex()
	{
		$this->checkLogin();
		
		if (pjAuth::factory()->hasAccess())
		{
			$this->appendJs('jquery.datagrid.js', PJ_FRAMEWORK_LIBS_PATH . 'pj/js/');
			$this->appendJs('pjAdminVouchers.js');
		} else {
			$this->sendForbidden();
			return;
		}
	}
}
?>
