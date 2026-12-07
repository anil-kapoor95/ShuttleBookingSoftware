INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'tr_err_whitespace', 'backend', 'Error / Only spaces not allowed', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='tr_err_whitespace');

INSERT INTO `plugin_base_multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjBaseField', l.`id`, 'title', 'This field can not contain only spaces.', 'script'
FROM `plugin_base_fields` f
JOIN (SELECT * FROM `plugin_base_locale`) l ON 1=1
WHERE f.`key`='tr_err_whitespace' AND NOT EXISTS (SELECT 1 FROM `plugin_base_multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjBaseField' AND m.`locale`=l.`id` AND m.`field`='title');

UPDATE `options` SET `value`=MD5(CONCAT(NOW(), RAND())) WHERE `key`='o_fields_index';
