-- Theme 11: labels (one row per existing language, taken from the English text; admin can edit them in Labels), options, default theme

INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'option_themes_ARRAY_11', 'arrays', 'Label / Theme 11', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='option_themes_ARRAY_11');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11Design', 'backend', 'Label / Theme 11 – Customize design', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11Design');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11DesignDesc', 'backend', 'Label / Pick a colour palette or choose your own colours, font and corner style. The changes apply to the booking widget while Theme 11 is in use.', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11DesignDesc');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11Palette', 'backend', 'Label / Colour palette', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11Palette');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11Colors', 'backend', 'Label / Colours', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11Colors');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11Font', 'backend', 'Label / Font', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11Font');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11Shape', 'backend', 'Label / Corner style', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11Shape');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11Shape_sharp', 'backend', 'Label / Sharp', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11Shape_sharp');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11Shape_soft', 'backend', 'Label / Soft', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11Shape_soft');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11Shape_round', 'backend', 'Label / Round', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11Shape_round');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11Border', 'backend', 'Label / Border width', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11Border');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11Bw_0', 'backend', 'Label / None', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11Bw_0');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11Bw_1', 'backend', 'Label / Thin', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11Bw_1');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11Bw_2', 'backend', 'Label / Medium', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11Bw_2');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11Save', 'backend', 'Label / Save design', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11Save');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11Reset', 'backend', 'Label / Reset to default', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11Reset');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11Saved', 'backend', 'Label / Design saved.', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11Saved');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11Pal_royal', 'backend', 'Label / Royal', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11Pal_royal');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11Pal_coral', 'backend', 'Label / Sunset Coral', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11Pal_coral');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11Pal_ocean', 'backend', 'Label / Ocean', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11Pal_ocean');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11Pal_gold', 'backend', 'Label / Midnight Gold', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11Pal_gold');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11Pal_forest', 'backend', 'Label / Forest', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11Pal_forest');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11Pal_plum', 'backend', 'Label / Plum', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11Pal_plum');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11Pal_slate', 'backend', 'Label / Slate', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11Pal_slate');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11Pal_rose', 'backend', 'Label / Rose', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11Pal_rose');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11Pal_amber', 'backend', 'Label / Amber', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11Pal_amber');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11C_accent', 'backend', 'Label / Primary / buttons', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11C_accent');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11C_accent_dark', 'backend', 'Label / Button hover', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11C_accent_dark');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11C_on_accent', 'backend', 'Label / Button text', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11C_on_accent');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11C_back', 'backend', 'Label / Back button', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11C_back');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11C_page', 'backend', 'Label / Page background', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11C_page');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11C_card', 'backend', 'Label / Card background', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11C_card');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11C_input', 'backend', 'Label / Field background', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11C_input');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11C_heading', 'backend', 'Label / Headings', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11C_heading');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11C_body', 'backend', 'Label / Body text', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11C_body');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11C_line', 'backend', 'Label / Borders', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11C_line');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11C_soft', 'backend', 'Label / Tinted areas', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11C_soft');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11Img', 'backend', 'Label / Photo corners', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11Img');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11Img_square', 'backend', 'Label / Square', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11Img_square');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11Img_rounded', 'backend', 'Label / Rounded', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11Img_rounded');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11Img_pill', 'backend', 'Label / Pill', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11Img_pill');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11Fit', 'backend', 'Label / Image fit', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11Fit');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11Fit_contain', 'backend', 'Label / Contain (whole photo)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11Fit_contain');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblTheme11Fit_cover', 'backend', 'Label / Cover (fill and crop)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='lblTheme11Fit_cover');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_choose_departure_time', 'frontend', 'Label / Choose departure time (Theme 11 vehicle card)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_choose_departure_time');
INSERT INTO `plugin_base_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_times_available', 'frontend', 'Label / Times available (Theme 11 vehicle card)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key`='front_times_available');

INSERT INTO `plugin_base_multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjBaseField', l.`id`, 'title', x.`content`, 'script' FROM `plugin_base_fields` f
JOIN (
 SELECT 'option_themes_ARRAY_11' AS `k`, 'Theme 11' AS `content`
 UNION ALL
 SELECT 'lblTheme11Design' AS `k`, 'Theme 11 – Customize design' AS `content`
 UNION ALL
 SELECT 'lblTheme11DesignDesc' AS `k`, 'Pick a colour palette or choose your own colours, font and corner style. The changes apply to the booking widget while Theme 11 is in use.' AS `content`
 UNION ALL
 SELECT 'lblTheme11Palette' AS `k`, 'Colour palette' AS `content`
 UNION ALL
 SELECT 'lblTheme11Colors' AS `k`, 'Colours' AS `content`
 UNION ALL
 SELECT 'lblTheme11Font' AS `k`, 'Font' AS `content`
 UNION ALL
 SELECT 'lblTheme11Shape' AS `k`, 'Corner style' AS `content`
 UNION ALL
 SELECT 'lblTheme11Shape_sharp' AS `k`, 'Sharp' AS `content`
 UNION ALL
 SELECT 'lblTheme11Shape_soft' AS `k`, 'Soft' AS `content`
 UNION ALL
 SELECT 'lblTheme11Shape_round' AS `k`, 'Round' AS `content`
 UNION ALL
 SELECT 'lblTheme11Border' AS `k`, 'Border width' AS `content`
 UNION ALL
 SELECT 'lblTheme11Bw_0' AS `k`, 'None' AS `content`
 UNION ALL
 SELECT 'lblTheme11Bw_1' AS `k`, 'Thin' AS `content`
 UNION ALL
 SELECT 'lblTheme11Bw_2' AS `k`, 'Medium' AS `content`
 UNION ALL
 SELECT 'lblTheme11Save' AS `k`, 'Save design' AS `content`
 UNION ALL
 SELECT 'lblTheme11Reset' AS `k`, 'Reset to default' AS `content`
 UNION ALL
 SELECT 'lblTheme11Saved' AS `k`, 'Design saved.' AS `content`
 UNION ALL
 SELECT 'lblTheme11Pal_royal' AS `k`, 'Royal' AS `content`
 UNION ALL
 SELECT 'lblTheme11Pal_coral' AS `k`, 'Sunset Coral' AS `content`
 UNION ALL
 SELECT 'lblTheme11Pal_ocean' AS `k`, 'Ocean' AS `content`
 UNION ALL
 SELECT 'lblTheme11Pal_gold' AS `k`, 'Midnight Gold' AS `content`
 UNION ALL
 SELECT 'lblTheme11Pal_forest' AS `k`, 'Forest' AS `content`
 UNION ALL
 SELECT 'lblTheme11Pal_plum' AS `k`, 'Plum' AS `content`
 UNION ALL
 SELECT 'lblTheme11Pal_slate' AS `k`, 'Slate' AS `content`
 UNION ALL
 SELECT 'lblTheme11Pal_rose' AS `k`, 'Rose' AS `content`
 UNION ALL
 SELECT 'lblTheme11Pal_amber' AS `k`, 'Amber' AS `content`
 UNION ALL
 SELECT 'lblTheme11C_accent' AS `k`, 'Primary / buttons' AS `content`
 UNION ALL
 SELECT 'lblTheme11C_accent_dark' AS `k`, 'Button hover' AS `content`
 UNION ALL
 SELECT 'lblTheme11C_on_accent' AS `k`, 'Button text' AS `content`
 UNION ALL
 SELECT 'lblTheme11C_back' AS `k`, 'Back button' AS `content`
 UNION ALL
 SELECT 'lblTheme11C_page' AS `k`, 'Page background' AS `content`
 UNION ALL
 SELECT 'lblTheme11C_card' AS `k`, 'Card background' AS `content`
 UNION ALL
 SELECT 'lblTheme11C_input' AS `k`, 'Field background' AS `content`
 UNION ALL
 SELECT 'lblTheme11C_heading' AS `k`, 'Headings' AS `content`
 UNION ALL
 SELECT 'lblTheme11C_body' AS `k`, 'Body text' AS `content`
 UNION ALL
 SELECT 'lblTheme11C_line' AS `k`, 'Borders' AS `content`
 UNION ALL
 SELECT 'lblTheme11C_soft' AS `k`, 'Tinted areas' AS `content`
 UNION ALL
 SELECT 'lblTheme11Img' AS `k`, 'Photo corners' AS `content`
 UNION ALL
 SELECT 'lblTheme11Img_square' AS `k`, 'Square' AS `content`
 UNION ALL
 SELECT 'lblTheme11Img_rounded' AS `k`, 'Rounded' AS `content`
 UNION ALL
 SELECT 'lblTheme11Img_pill' AS `k`, 'Pill' AS `content`
 UNION ALL
 SELECT 'lblTheme11Fit' AS `k`, 'Image fit' AS `content`
 UNION ALL
 SELECT 'lblTheme11Fit_contain' AS `k`, 'Contain (whole photo)' AS `content`
 UNION ALL
 SELECT 'lblTheme11Fit_cover' AS `k`, 'Cover (fill and crop)' AS `content`
 UNION ALL
 SELECT 'front_choose_departure_time' AS `k`, 'Choose departure time' AS `content`
 UNION ALL
 SELECT 'front_times_available' AS `k`, 'Times available' AS `content`
) x ON x.`k` = f.`key`
JOIN (SELECT * FROM `plugin_base_locale`) l ON 1=1
WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjBaseField' AND m.`locale`=l.`id` AND m.`field`='title');

INSERT INTO `options` (`foreign_id`, `key`, `tab_id`, `value`, `label`, `type`, `order`, `is_visible`, `style`) SELECT 1, 'o_theme11_design', 99, '', NULL, 'string', NULL, 0, NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `options` WHERE `foreign_id`=1 AND `key`='o_theme11_design');
UPDATE `options` SET `value`='theme1|theme2|theme3|theme4|theme5|theme6|theme7|theme8|theme9|theme10|theme11::theme11', `label`='Theme 1|Theme 2|Theme 3|Theme 4|Theme 5|Theme 6|Theme 7|Theme 8|Theme 9|Theme 10|Theme 11' WHERE `key`='o_theme';
-- make the admin/front label cache reload so the new labels show immediately
UPDATE `options` SET `value`=MD5(CONCAT(NOW(), RAND())) WHERE `key`='o_fields_index';
