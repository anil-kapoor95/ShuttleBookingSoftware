<?php
/* Re-rendered voucher box + prices (used after apply / remove) */
$pjSbsIs11 = ($controller->_get->check('theme') ? $controller->_get->toString('theme') : (isset($tpl['option_arr']['o_theme']) ? $tpl['option_arr']['o_theme'] : '')) === 'theme11';
$STORE = @$_SESSION[$controller->defaultStore];
$SEARCH = @$_SESSION[$controller->defaultStore]['search'];
$traveling = $SEARCH['traveling'];
$index = $controller->_get->toInt('index');
if ($pjSbsIs11)
{
	include dirname(__FILE__) . '/theme11/elements/pricebox.php';
} else {
	include dirname(__FILE__) . '/elements/pricebox.php';
}
