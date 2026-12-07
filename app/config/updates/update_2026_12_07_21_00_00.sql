INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_err_search_invalid', 'frontend', 'Error / Search is not valid', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_err_search_invalid');

INSERT INTO `plugin_base_multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjBaseField', l.`id`, 'title', 'Please choose a valid pickup and drop-off location.', 'script'
FROM `plugin_base_fields` f
JOIN (SELECT * FROM `plugin_base_locale`) l ON 1=1
WHERE f.`key`='front_err_search_invalid' AND NOT EXISTS (SELECT 1 FROM `plugin_base_multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjBaseField' AND m.`locale`=l.`id` AND m.`field`='title');

INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_err_passengers', 'frontend', 'Error / Passengers not valid', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_err_passengers');

INSERT INTO `plugin_base_multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjBaseField', l.`id`, 'title', 'Please enter a valid number of passengers (at least 1).', 'script'
FROM `plugin_base_fields` f
JOIN (SELECT * FROM `plugin_base_locale`) l ON 1=1
WHERE f.`key`='front_err_passengers' AND NOT EXISTS (SELECT 1 FROM `plugin_base_multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjBaseField' AND m.`locale`=l.`id` AND m.`field`='title');

INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_err_date_invalid', 'frontend', 'Error / Date not valid', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_err_date_invalid');

INSERT INTO `plugin_base_multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjBaseField', l.`id`, 'title', 'Please enter a valid date.', 'script'
FROM `plugin_base_fields` f
JOIN (SELECT * FROM `plugin_base_locale`) l ON 1=1
WHERE f.`key`='front_err_date_invalid' AND NOT EXISTS (SELECT 1 FROM `plugin_base_multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjBaseField' AND m.`locale`=l.`id` AND m.`field`='title');

INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_err_date_past', 'frontend', 'Error / Date in the past', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_err_date_past');

INSERT INTO `plugin_base_multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjBaseField', l.`id`, 'title', 'The date can not be in the past.', 'script'
FROM `plugin_base_fields` f
JOIN (SELECT * FROM `plugin_base_locale`) l ON 1=1
WHERE f.`key`='front_err_date_past' AND NOT EXISTS (SELECT 1 FROM `plugin_base_multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjBaseField' AND m.`locale`=l.`id` AND m.`field`='title');

INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_err_selection', 'frontend', 'Error / Vehicle or time not available', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_err_selection');

INSERT INTO `plugin_base_multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjBaseField', l.`id`, 'title', 'This vehicle or time is not available any more for your search. Please go back and choose again.', 'script'
FROM `plugin_base_fields` f
JOIN (SELECT * FROM `plugin_base_locale`) l ON 1=1
WHERE f.`key`='front_err_selection' AND NOT EXISTS (SELECT 1 FROM `plugin_base_multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjBaseField' AND m.`locale`=l.`id` AND m.`field`='title');

INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_err_checkout', 'frontend', 'Error / Details not valid', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_err_checkout');

INSERT INTO `plugin_base_multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjBaseField', l.`id`, 'title', 'Please check your details: all required fields, a valid e-mail address and phone number, the terms and a payment method.', 'script'
FROM `plugin_base_fields` f
JOIN (SELECT * FROM `plugin_base_locale`) l ON 1=1
WHERE f.`key`='front_err_checkout' AND NOT EXISTS (SELECT 1 FROM `plugin_base_multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjBaseField' AND m.`locale`=l.`id` AND m.`field`='title');

INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'tr_err_phone', 'backend', 'Error / Phone not valid', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='tr_err_phone');

INSERT INTO `plugin_base_multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjBaseField', l.`id`, 'title', 'Please enter a valid phone number (digits, +, spaces, dashes or brackets).', 'script'
FROM `plugin_base_fields` f
JOIN (SELECT * FROM `plugin_base_locale`) l ON 1=1
WHERE f.`key`='tr_err_phone' AND NOT EXISTS (SELECT 1 FROM `plugin_base_multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjBaseField' AND m.`locale`=l.`id` AND m.`field`='title');

UPDATE `options` SET `value`=MD5(CONCAT(NOW(), RAND())) WHERE `key`='o_fields_index';
