-- Enquiry (admin booking) client validation and voucher: new labels, one row per language is created for every existing locale.
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblEnqEmailInvalid', 'backend', 'Label / Enquiry invalid email', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblEnqEmailInvalid');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblEnqVoucherPlaceholder', 'backend', 'Label / Enquiry voucher placeholder', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblEnqVoucherPlaceholder');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblEnqVoucherApply', 'backend', 'Label / Enquiry apply voucher', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblEnqVoucherApply');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblEnqVoucherRemove', 'backend', 'Label / Enquiry remove voucher', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblEnqVoucherRemove');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblEnqVoucherApplied', 'backend', 'Message / Enquiry voucher applied', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblEnqVoucherApplied');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblEnqVoucherRemoved', 'backend', 'Message / Enquiry voucher removed', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblEnqVoucherRemoved');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblEnqVoucherUnapplied', 'backend', 'Message / Enquiry voucher not applied', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblEnqVoucherUnapplied');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblEnqVoucherDropped', 'backend', 'Message / Enquiry voucher no longer valid', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblEnqVoucherDropped');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblEnqAfterDiscount', 'backend', 'Label / Enquiry amount after discount', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblEnqAfterDiscount');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'error_titles_ARRAY_ABB09', 'arrays', 'error_titles_ARRAY_ABB09', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='error_titles_ARRAY_ABB09');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'error_bodies_ARRAY_ABB09', 'arrays', 'error_bodies_ARRAY_ABB09', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='error_bodies_ARRAY_ABB09');

INSERT INTO `plugin_base_multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjBaseField', l.`id`, 'title', x.`content`, 'script'
FROM `plugin_base_fields` f
JOIN (
 SELECT 'lblEnqEmailInvalid' AS `k`, 'Please enter a valid email address.' AS `content`
 UNION ALL
 SELECT 'lblEnqVoucherPlaceholder' AS `k`, 'Enter voucher code' AS `content`
 UNION ALL
 SELECT 'lblEnqVoucherApply' AS `k`, 'Apply' AS `content`
 UNION ALL
 SELECT 'lblEnqVoucherRemove' AS `k`, 'Remove' AS `content`
 UNION ALL
 SELECT 'lblEnqVoucherApplied' AS `k`, 'Voucher applied successfully.' AS `content`
 UNION ALL
 SELECT 'lblEnqVoucherRemoved' AS `k`, 'Voucher removed.' AS `content`
 UNION ALL
 SELECT 'lblEnqVoucherUnapplied' AS `k`, 'Please apply the voucher code or clear the field.' AS `content`
 UNION ALL
 SELECT 'lblEnqVoucherDropped' AS `k`, 'The voucher was removed because it is no longer valid for these booking details.' AS `content`
 UNION ALL
 SELECT 'lblEnqAfterDiscount' AS `k`, 'Amount after discount' AS `content`
 UNION ALL
 SELECT 'error_titles_ARRAY_ABB09' AS `k`, 'Reservation failed to update' AS `content`
 UNION ALL
 SELECT 'error_bodies_ARRAY_ABB09' AS `k`, 'We are sorry that the reservation could not be updated. Please check the client and voucher details and try again.' AS `content`
) x ON x.`k` = f.`key`
JOIN (SELECT * FROM `plugin_base_locale`) l ON 1=1
WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjBaseField' AND m.`locale`=l.`id` AND m.`field`='title');

-- Notification tokens help: add {VoucherCode} and {Discount} after {Deposit}
UPDATE `plugin_base_multi_lang` SET `content` = REPLACE(`content`, '{Deposit}<br/>', '{Deposit}<br/>{VoucherCode}<br/>{Discount}<br/>')
WHERE `model`='pjBaseField' AND `field`='title' AND `content` LIKE '%Available Tokens%' AND `content` LIKE '%{Deposit}<br/>%' AND `content` NOT LIKE '%{VoucherCode}%';
UPDATE `options` SET `value`=MD5(CONCAT(NOW(), RAND())) WHERE `key`='o_fields_index';
