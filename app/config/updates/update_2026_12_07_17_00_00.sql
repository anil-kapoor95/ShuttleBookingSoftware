INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'menu_request_customization', 'backend', 'Menu / Request customization', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='menu_request_customization');

INSERT INTO `plugin_base_multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjBaseField', l.`id`, 'title', x.`content`, 'script'
FROM `plugin_base_fields` f
JOIN (
 SELECT 'menu_request_customization' AS `k`, 'Request customization' AS `content`
) x ON x.`k` = f.`key`
JOIN (SELECT * FROM `plugin_base_locale`) l ON 1=1
WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjBaseField' AND m.`locale`=l.`id` AND m.`field`='title');
UPDATE `options` SET `value`=MD5(CONCAT(NOW(), RAND())) WHERE `key`='o_fields_index';
