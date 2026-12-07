-- Used vouchers cannot be deleted: message label (a row is created for every existing language).
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherInUse', 'backend', 'Message / Voucher in use cannot be deleted', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblVoucherInUse');

INSERT INTO `plugin_base_multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjBaseField', l.`id`, 'title', 'This voucher has been used in enquiries and cannot be deleted. Set it to inactive instead.', 'script'
FROM `plugin_base_fields` f
JOIN (SELECT * FROM `plugin_base_locale`) l ON 1=1
WHERE f.`key`='lblVoucherInUse' AND NOT EXISTS (SELECT 1 FROM `plugin_base_multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjBaseField' AND m.`locale`=l.`id` AND m.`field`='title');
UPDATE `options` SET `value`=MD5(CONCAT(NOW(), RAND())) WHERE `key`='o_fields_index';
