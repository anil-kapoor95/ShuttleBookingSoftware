-- Vouchers (promo codes): tables, booking columns and labels. Label texts can be edited in the admin under Options > Labels (every language).
CREATE TABLE IF NOT EXISTS `vouchers` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `type` enum('percent','amount') NOT NULL DEFAULT 'percent',
  `discount` decimal(9,2) unsigned NOT NULL DEFAULT '0.00',
  `valid` enum('fixed','period','recurring') NOT NULL DEFAULT 'period',
  `date_from` date DEFAULT NULL,
  `date_to` date DEFAULT NULL,
  `time_from` time DEFAULT NULL,
  `time_to` time DEFAULT NULL,
  `every` enum('sunday','monday','tuesday','wednesday','thursday','friday','saturday') DEFAULT NULL,
  `min_amount` decimal(9,2) unsigned DEFAULT NULL,
  `max_discount` decimal(9,2) unsigned DEFAULT NULL,
  `usage_limit` int(10) unsigned DEFAULT NULL,
  `per_customer_limit` int(10) unsigned DEFAULT NULL,
  `status` enum('T','F') NOT NULL DEFAULT 'T',
  `created` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `vouchers_lines` (
  `voucher_id` int(10) unsigned NOT NULL,
  `line_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`voucher_id`,`line_id`),
  KEY `line_id` (`line_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `voucher_usage` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `voucher_id` int(10) unsigned DEFAULT NULL,
  `booking_id` int(10) unsigned DEFAULT NULL,
  `voucher_code` varchar(50) DEFAULT NULL,
  `discount_type` varchar(20) DEFAULT NULL,
  `discount_value` decimal(9,2) DEFAULT NULL,
  `discount_amount` decimal(9,2) DEFAULT NULL,
  `subtotal_before` decimal(9,2) DEFAULT NULL,
  `currency` varchar(10) DEFAULT NULL,
  `client_email` varchar(255) DEFAULT NULL,
  `ip` varchar(255) DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `booking_id` (`booking_id`),
  KEY `voucher_id` (`voucher_id`),
  KEY `client_email` (`client_email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

SET @sbs_c := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME LIKE '%shuttle\_bookings' AND COLUMN_NAME = 'voucher_id');
SET @sbs_s := IF(@sbs_c = 0, 'ALTER TABLE `bookings` ADD COLUMN `voucher_id` int(10) unsigned DEFAULT NULL, ADD COLUMN `voucher_code` varchar(50) DEFAULT NULL, ADD COLUMN `discount` decimal(9,2) unsigned NOT NULL DEFAULT ''0.00'', ADD KEY `voucher_id` (`voucher_id`)', 'DO 0');
PREPARE sbs_st FROM @sbs_s;
EXECUTE sbs_st;
DEALLOCATE PREPARE sbs_st;

INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_title', 'frontend', 'Label / Voucher box title', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_voucher_title');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_label', 'frontend', 'Label / Voucher code field label', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_voucher_label');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_placeholder', 'frontend', 'Label / Voucher code placeholder', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_voucher_placeholder');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_apply', 'frontend', 'Button / Apply voucher', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_voucher_apply');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_remove', 'frontend', 'Button / Remove voucher', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_voucher_remove');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_discount', 'frontend', 'Label / Voucher discount row', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_voucher_discount');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_amount_after_discount', 'frontend', 'Label / Amount after discount row', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_amount_after_discount');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_applied', 'frontend', 'Message / Voucher applied', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_voucher_applied');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_removed', 'frontend', 'Message / Voucher removed', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_voucher_removed');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_saved', 'frontend', 'Message / You save (use %s for the amount)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_voucher_saved');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_code', 'frontend', 'Label / Voucher code (summary)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_voucher_code');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_err_empty', 'frontend', 'Error / Voucher code is empty', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_voucher_err_empty');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_err_invalid', 'frontend', 'Error / Voucher code has invalid characters', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_voucher_err_invalid');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_err_notfound', 'frontend', 'Error / Voucher not found or inactive', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_voucher_err_notfound');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_err_expired', 'frontend', 'Error / Voucher expired or not valid on the booking date and time', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_voucher_err_expired');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_err_line', 'frontend', 'Error / Voucher not valid for the selected vehicle', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_voucher_err_line');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_err_date', 'frontend', 'Error / Booking date or time missing', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_voucher_err_date');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_err_min', 'frontend', 'Error / Minimum booking amount (use %s for the amount)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_voucher_err_min');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_err_limit', 'frontend', 'Error / Voucher usage limit reached', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_voucher_err_limit');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_err_customer', 'frontend', 'Error / Voucher already used by this customer', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_voucher_err_customer');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_err_applied', 'frontend', 'Error / Voucher is already applied', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_voucher_err_applied');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_err_unapplied', 'frontend', 'Error / Voucher typed but not applied', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_voucher_err_unapplied');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_err_changed', 'frontend', 'Error / Voucher no longer valid for the booking', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_voucher_err_changed');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'menuVouchers', 'backend', 'Menu / Vouchers', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='menuVouchers');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'infoVouchersTitle', 'backend', 'Infobox / Vouchers', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='infoVouchersTitle');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'infoVouchersDesc', 'backend', 'Infobox / Vouchers', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='infoVouchersDesc');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'infoAddVoucherTitle', 'backend', 'Infobox / Add voucher', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='infoAddVoucherTitle');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'infoAddVoucherDesc', 'backend', 'Infobox / Add voucher', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='infoAddVoucherDesc');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'infoUpdateVoucherTitle', 'backend', 'Infobox / Update voucher', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='infoUpdateVoucherTitle');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'infoUpdateVoucherDesc', 'backend', 'Infobox / Update voucher', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='infoUpdateVoucherDesc');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'btnAddVoucher', 'backend', 'Button / + Add voucher', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='btnAddVoucher');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherCode', 'backend', 'Label / Voucher code', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherCode');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherGenerate', 'backend', 'Button / Generate code', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherGenerate');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherType', 'backend', 'Label / Discount type', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherType');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherTypePercent', 'backend', 'Label / Percentage', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherTypePercent');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherTypeAmount', 'backend', 'Label / Fixed amount', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherTypeAmount');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherDiscount', 'backend', 'Label / Discount', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherDiscount');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherValid', 'backend', 'Label / Valid', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherValid');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherValidFixed', 'backend', 'Label / Fixed date', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherValidFixed');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherValidPeriod', 'backend', 'Label / Date period', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherValidPeriod');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherValidRecurring', 'backend', 'Label / Recurring (weekly)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherValidRecurring');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherEvery', 'backend', 'Label / Every (weekday)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherEvery');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherDate', 'backend', 'Label / Date', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherDate');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherDateFrom', 'backend', 'Label / Date from', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherDateFrom');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherDateTo', 'backend', 'Label / Date to', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherDateTo');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherTimeFrom', 'backend', 'Label / Time from', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherTimeFrom');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherTimeTo', 'backend', 'Label / Time to', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherTimeTo');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherLines', 'backend', 'Label / Vehicles', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherLines');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherAllLines', 'backend', 'Label / All vehicles', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherAllLines');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherLinesHint', 'backend', 'Label / Voucher vehicles hint', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherLinesHint');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherUsed', 'backend', 'Label / Times used', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherUsed');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherMinAmount', 'backend', 'Label / Minimum booking amount', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherMinAmount');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherMaxDiscount', 'backend', 'Label / Maximum discount', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherMaxDiscount');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherUsageLimit', 'backend', 'Label / Total usage limit', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherUsageLimit');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherPerCustomer', 'backend', 'Label / Usage limit per customer', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherPerCustomer');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherNoLimitHint', 'backend', 'Label / Leave empty for no limit', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherNoLimitHint');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherCodeExists', 'backend', 'Error / Voucher code exists', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherCodeExists');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherDateRange', 'backend', 'Error / End is not after start', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherDateRange');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherPercentMax', 'backend', 'Error / Percentage above 100', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherPercentMax');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherSecDetails', 'backend', 'Label / Voucher form section', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherSecDetails');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherSecValidity', 'backend', 'Label / Voucher form section', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherSecValidity');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherSecLimits', 'backend', 'Label / Voucher form section', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherSecLimits');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherMsgAdded', 'backend', 'Message / Voucher added', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherMsgAdded');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherMsgAddFail', 'backend', 'Message / Voucher failed to add', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherMsgAddFail');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherMsgUpdated', 'backend', 'Message / Voucher updated', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherMsgUpdated');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherMsgUpdateFail', 'backend', 'Message / Voucher failed to update', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherMsgUpdateFail');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherMsgNotFound', 'backend', 'Message / Voucher not found', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherMsgNotFound');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblBookingVoucher', 'backend', 'Label / Voucher code (booking)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblBookingVoucher');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblBookingDiscount', 'backend', 'Label / Voucher discount (booking)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblBookingDiscount');

INSERT INTO `plugin_base_multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjBaseField', l.`id`, 'title', x.`content`, 'script'
FROM `plugin_base_fields` f
JOIN (
 SELECT 'front_voucher_title' AS `k`, 'Voucher' AS `content`
 UNION ALL
 SELECT 'front_voucher_label' AS `k`, 'Voucher code' AS `content`
 UNION ALL
 SELECT 'front_voucher_placeholder' AS `k`, 'Enter voucher code' AS `content`
 UNION ALL
 SELECT 'front_voucher_apply' AS `k`, 'Apply' AS `content`
 UNION ALL
 SELECT 'front_voucher_remove' AS `k`, 'Remove' AS `content`
 UNION ALL
 SELECT 'front_voucher_discount' AS `k`, 'Voucher discount' AS `content`
 UNION ALL
 SELECT 'front_amount_after_discount' AS `k`, 'Amount after discount' AS `content`
 UNION ALL
 SELECT 'front_voucher_applied' AS `k`, 'Voucher applied successfully.' AS `content`
 UNION ALL
 SELECT 'front_voucher_removed' AS `k`, 'Voucher removed.' AS `content`
 UNION ALL
 SELECT 'front_voucher_saved' AS `k`, 'You save %s' AS `content`
 UNION ALL
 SELECT 'front_voucher_code' AS `k`, 'Voucher code' AS `content`
 UNION ALL
 SELECT 'front_voucher_err_empty' AS `k`, 'Enter a voucher code.' AS `content`
 UNION ALL
 SELECT 'front_voucher_err_invalid' AS `k`, 'Invalid voucher code.' AS `content`
 UNION ALL
 SELECT 'front_voucher_err_notfound' AS `k`, 'Invalid voucher code.' AS `content`
 UNION ALL
 SELECT 'front_voucher_err_expired' AS `k`, 'This voucher has expired or is not valid for your booking date and time.' AS `content`
 UNION ALL
 SELECT 'front_voucher_err_line' AS `k`, 'This voucher is not valid for the selected vehicle.' AS `content`
 UNION ALL
 SELECT 'front_voucher_err_date' AS `k`, 'Select a booking date and time first.' AS `content`
 UNION ALL
 SELECT 'front_voucher_err_min' AS `k`, 'A minimum booking amount of %s is required for this voucher.' AS `content`
 UNION ALL
 SELECT 'front_voucher_err_limit' AS `k`, 'This voucher has reached its usage limit.' AS `content`
 UNION ALL
 SELECT 'front_voucher_err_customer' AS `k`, 'You have already used this voucher the maximum number of times.' AS `content`
 UNION ALL
 SELECT 'front_voucher_err_applied' AS `k`, 'This voucher is already applied.' AS `content`
 UNION ALL
 SELECT 'front_voucher_err_unapplied' AS `k`, 'Apply the voucher code or clear the field.' AS `content`
 UNION ALL
 SELECT 'front_voucher_err_changed' AS `k`, 'The voucher is no longer valid for your booking and has been removed.' AS `content`
 UNION ALL
 SELECT 'menuVouchers' AS `k`, 'Vouchers' AS `content`
 UNION ALL
 SELECT 'infoVouchersTitle' AS `k`, 'Vouchers' AS `content`
 UNION ALL
 SELECT 'infoVouchersDesc' AS `k`, 'Create promo codes that give customers a discount on their booking. A voucher can be limited to certain vehicles, a date and time range, a minimum booking amount and a number of uses.' AS `content`
 UNION ALL
 SELECT 'infoAddVoucherTitle' AS `k`, 'Add voucher' AS `content`
 UNION ALL
 SELECT 'infoAddVoucherDesc' AS `k`, 'Fill in the form below to add a new voucher.' AS `content`
 UNION ALL
 SELECT 'infoUpdateVoucherTitle' AS `k`, 'Update voucher' AS `content`
 UNION ALL
 SELECT 'infoUpdateVoucherDesc' AS `k`, 'Make any changes in the form below to update the voucher.' AS `content`
 UNION ALL
 SELECT 'btnAddVoucher' AS `k`, '+ Add voucher' AS `content`
 UNION ALL
 SELECT 'lblVoucherCode' AS `k`, 'Voucher code' AS `content`
 UNION ALL
 SELECT 'lblVoucherGenerate' AS `k`, 'Generate' AS `content`
 UNION ALL
 SELECT 'lblVoucherType' AS `k`, 'Discount type' AS `content`
 UNION ALL
 SELECT 'lblVoucherTypePercent' AS `k`, 'Percentage' AS `content`
 UNION ALL
 SELECT 'lblVoucherTypeAmount' AS `k`, 'Fixed amount' AS `content`
 UNION ALL
 SELECT 'lblVoucherDiscount' AS `k`, 'Discount' AS `content`
 UNION ALL
 SELECT 'lblVoucherValid' AS `k`, 'Valid' AS `content`
 UNION ALL
 SELECT 'lblVoucherValidFixed' AS `k`, 'Fixed date' AS `content`
 UNION ALL
 SELECT 'lblVoucherValidPeriod' AS `k`, 'Date period' AS `content`
 UNION ALL
 SELECT 'lblVoucherValidRecurring' AS `k`, 'Recurring (weekly)' AS `content`
 UNION ALL
 SELECT 'lblVoucherEvery' AS `k`, 'Every' AS `content`
 UNION ALL
 SELECT 'lblVoucherDate' AS `k`, 'Date' AS `content`
 UNION ALL
 SELECT 'lblVoucherDateFrom' AS `k`, 'Date from' AS `content`
 UNION ALL
 SELECT 'lblVoucherDateTo' AS `k`, 'Date to' AS `content`
 UNION ALL
 SELECT 'lblVoucherTimeFrom' AS `k`, 'Time from' AS `content`
 UNION ALL
 SELECT 'lblVoucherTimeTo' AS `k`, 'Time to' AS `content`
 UNION ALL
 SELECT 'lblVoucherLines' AS `k`, 'Vehicles' AS `content`
 UNION ALL
 SELECT 'lblVoucherAllLines' AS `k`, 'All vehicles' AS `content`
 UNION ALL
 SELECT 'lblVoucherLinesHint' AS `k`, 'Pick specific vehicles to restrict the voucher. Leave empty to allow every vehicle.' AS `content`
 UNION ALL
 SELECT 'lblVoucherUsed' AS `k`, 'Used' AS `content`
 UNION ALL
 SELECT 'lblVoucherMinAmount' AS `k`, 'Minimum booking amount' AS `content`
 UNION ALL
 SELECT 'lblVoucherMaxDiscount' AS `k`, 'Maximum discount' AS `content`
 UNION ALL
 SELECT 'lblVoucherUsageLimit' AS `k`, 'Total usage limit' AS `content`
 UNION ALL
 SELECT 'lblVoucherPerCustomer' AS `k`, 'Usage limit per customer' AS `content`
 UNION ALL
 SELECT 'lblVoucherNoLimitHint' AS `k`, 'Leave empty for no limit.' AS `content`
 UNION ALL
 SELECT 'lblVoucherCodeExists' AS `k`, 'This code is already in use.' AS `content`
 UNION ALL
 SELECT 'lblVoucherDateRange' AS `k`, 'The end must be after the start.' AS `content`
 UNION ALL
 SELECT 'lblVoucherPercentMax' AS `k`, 'The percentage cannot be more than 100.' AS `content`
 UNION ALL
 SELECT 'lblVoucherSecDetails' AS `k`, 'Voucher details' AS `content`
 UNION ALL
 SELECT 'lblVoucherSecValidity' AS `k`, 'Validity' AS `content`
 UNION ALL
 SELECT 'lblVoucherSecLimits' AS `k`, 'Restrictions' AS `content`
 UNION ALL
 SELECT 'lblVoucherMsgAdded' AS `k`, 'The voucher has been added.' AS `content`
 UNION ALL
 SELECT 'lblVoucherMsgAddFail' AS `k`, 'The voucher could not be saved. Please check the details and that the code is unique.' AS `content`
 UNION ALL
 SELECT 'lblVoucherMsgUpdated' AS `k`, 'The voucher has been updated.' AS `content`
 UNION ALL
 SELECT 'lblVoucherMsgUpdateFail' AS `k`, 'The voucher could not be updated. Please check the details and that the code is unique.' AS `content`
 UNION ALL
 SELECT 'lblVoucherMsgNotFound' AS `k`, 'The voucher you are trying to edit does not exist.' AS `content`
 UNION ALL
 SELECT 'lblBookingVoucher' AS `k`, 'Voucher code' AS `content`
 UNION ALL
 SELECT 'lblBookingDiscount' AS `k`, 'Voucher discount' AS `content`
) x ON x.`k` = f.`key`
JOIN (SELECT * FROM `plugin_base_locale`) l ON 1=1
WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjBaseField' AND m.`locale`=l.`id` AND m.`field`='title');
UPDATE `options` SET `value`=MD5(CONCAT(NOW(), RAND())) WHERE `key`='o_fields_index';
