INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_err_load', 'frontend', 'Error / Booking form could not be loaded (Install Code)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_err_load');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_err_network', 'frontend', 'Error / Network or server error', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_err_network');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_err_vehicles', 'frontend', 'Error / Vehicles could not be loaded', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_err_vehicles');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_err_session', 'frontend', 'Error / Search session expired', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_err_session');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_btn_retry', 'frontend', 'Button / Try again', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_btn_retry');

INSERT INTO `plugin_base_multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjBaseField', l.`id`, 'title', x.`content`, 'script'
FROM `plugin_base_fields` f
JOIN (
 SELECT 'front_err_load' AS `k`, 'The booking form could not be loaded. Please check that the Install Code is correct and that the booking server is reachable, then try again.' AS `content` UNION ALL
 SELECT 'front_err_network' AS `k`, 'A network or server error occurred. Please check your connection and try again.' AS `content` UNION ALL
 SELECT 'front_err_vehicles' AS `k`, 'We could not load the available vehicles. Please try again.' AS `content` UNION ALL
 SELECT 'front_err_session' AS `k`, 'Your search session has expired. Please search again.' AS `content` UNION ALL
 SELECT 'front_btn_retry' AS `k`, 'Try again' AS `content`
) x ON x.`k` = f.`key`
JOIN (SELECT * FROM `plugin_base_locale`) l ON 1=1
WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjBaseField' AND m.`locale`=l.`id` AND m.`field`='title');
UPDATE `options` SET `value`=MD5(CONCAT(NOW(), RAND())) WHERE `key`='o_fields_index';
