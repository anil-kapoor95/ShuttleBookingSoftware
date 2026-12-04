INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_your_transfer', 'frontend', 'Label / Your transfer (Theme 11 checkout)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_your_transfer');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_vehicle', 'frontend', 'Label / Vehicle (Theme 11 checkout)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_vehicle');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_payment', 'frontend', 'Label / Payment (Theme 11 checkout)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_payment');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_name', 'frontend', 'Label / Name (Theme 11 checkout)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_name');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_flight', 'frontend', 'Label / Flight (Theme 11 checkout)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_flight');

INSERT INTO `plugin_base_multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjBaseField', l.`id`, 'title', x.`content`, 'script'
FROM `plugin_base_fields` f
JOIN (
 SELECT 'front_your_transfer' AS `k`, 'Your transfer' AS `content`
 UNION ALL
 SELECT 'front_vehicle' AS `k`, 'Vehicle' AS `content`
 UNION ALL
 SELECT 'front_payment' AS `k`, 'Payment' AS `content`
 UNION ALL
 SELECT 'front_name' AS `k`, 'Name' AS `content`
 UNION ALL
 SELECT 'front_flight' AS `k`, 'Flight' AS `content`
) x ON x.`k` = f.`key`
JOIN (SELECT * FROM `plugin_base_locale`) l ON 1=1
WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjBaseField' AND m.`locale`=l.`id` AND m.`field`='title');
UPDATE `options` SET `value`=MD5(CONCAT(NOW(), RAND())) WHERE `key`='o_fields_index';
