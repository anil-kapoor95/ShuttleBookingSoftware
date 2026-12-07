<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
class pjVoucherUsageModel extends pjAppModel
{
	protected $primaryKey = 'id';
	
	protected $table = 'voucher_usage';
	
	protected $schema = array(
		array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
		array('name' => 'voucher_id', 'type' => 'int', 'default' => ':NULL'),
		array('name' => 'booking_id', 'type' => 'int', 'default' => ':NULL'),
		array('name' => 'voucher_code', 'type' => 'varchar', 'default' => ':NULL'),
		array('name' => 'discount_type', 'type' => 'varchar', 'default' => ':NULL'),
		array('name' => 'discount_value', 'type' => 'decimal', 'default' => ':NULL'),
		array('name' => 'discount_amount', 'type' => 'decimal', 'default' => ':NULL'),
		array('name' => 'subtotal_before', 'type' => 'decimal', 'default' => ':NULL'),
		array('name' => 'currency', 'type' => 'varchar', 'default' => ':NULL'),
		array('name' => 'client_email', 'type' => 'varchar', 'default' => ':NULL'),
		array('name' => 'ip', 'type' => 'varchar', 'default' => ':NULL'),
		array('name' => 'created', 'type' => 'datetime', 'default' => ':NOW()')
	);
	
	public static function factory($attr=array())
	{
		return new self($attr);
	}
}
?>
