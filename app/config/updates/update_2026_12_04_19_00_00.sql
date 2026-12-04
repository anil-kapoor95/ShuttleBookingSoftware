INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_airport_terminal', 'frontend', 'Label / Airport / Terminal (Theme 11 search)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_airport_terminal');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_dropoff_location', 'frontend', 'Label / Drop-off location (Theme 11 search)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_dropoff_location');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_pickup_location', 'frontend', 'Label / Pick-up location (Theme 11 search)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_pickup_location');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_departure_date', 'frontend', 'Label / Departure date (Theme 11 search)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_departure_date');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_step_airport', 'frontend', 'Label / Choose airport (Theme 11 search)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_step_airport');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_step_vehicle', 'frontend', 'Label / Select vehicle (Theme 11 search)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_step_vehicle');

INSERT INTO `plugin_base_multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjBaseField', l.`id`, 'title', x.`content`, 'script'
FROM `plugin_base_fields` f
JOIN (
 SELECT 'front_airport_terminal' AS `k`, 'Airport / Terminal' AS `content`
 UNION ALL
 SELECT 'front_dropoff_location' AS `k`, 'Drop-off location' AS `content`
 UNION ALL
 SELECT 'front_pickup_location' AS `k`, 'Pick-up location' AS `content`
 UNION ALL
 SELECT 'front_departure_date' AS `k`, 'Departure date' AS `content`
 UNION ALL
 SELECT 'front_step_airport' AS `k`, 'Choose airport' AS `content`
 UNION ALL
 SELECT 'front_step_vehicle' AS `k`, 'Select vehicle' AS `content`
) x ON x.`k` = f.`key`
JOIN (SELECT * FROM `plugin_base_locale`) l ON 1=1
WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjBaseField' AND m.`locale`=l.`id` AND m.`field`='title');
UPDATE `options` SET `value`=MD5(CONCAT(NOW(), RAND())) WHERE `key`='o_fields_index';
