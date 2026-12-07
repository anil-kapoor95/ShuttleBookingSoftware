INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_search_title', 'frontend', 'Label / Search card title (Theme 11)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_search_title');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_search_subtitle', 'frontend', 'Label / Search card subtitle (Theme 11)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_search_subtitle');

INSERT INTO `plugin_base_multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjBaseField', l.`id`, 'title', x.`content`, 'script'
FROM `plugin_base_fields` f
JOIN (
 SELECT 'front_search_title' AS `k`, 'Where are we taking you?' AS `content`
 UNION ALL
 SELECT 'front_search_subtitle' AS `k`, 'Pick your airport, destination and date. Your price is shown in the next step.' AS `content`
) x ON x.`k` = f.`key`
JOIN (SELECT * FROM `plugin_base_locale`) l ON 1=1
WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjBaseField' AND m.`locale`=l.`id` AND m.`field`='title');
UPDATE `options` SET `value`=MD5(CONCAT(NOW(), RAND())) WHERE `key`='o_fields_index';
