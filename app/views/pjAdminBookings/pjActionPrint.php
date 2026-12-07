<div style="margin-bottom: 14px; margin-top: 10px; font-weight: bold; font-size: 16px;">
<?php
if(!$controller->_get->check('id'))
{ 
    $record = $controller->_get->toString('record');
    if (!empty($record))
	{ 
		__('lblReservationPrintList');
	}else{
		__('lblTodayTransfers');
	}
}else{
	
} 
?>
</div>
<?php
if(!$controller->_get->check('id'))
{ 
	include PJ_VIEWS_PATH . 'pjAdminBookings/elements/list.php'; 
}else{
	$pickup_arr = $tpl['transfer_arr'][0];
	include PJ_VIEWS_PATH . 'pjAdminBookings/elements/invoice.php'; 
} 
?>