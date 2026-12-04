<?php
$t11_design = pjTheme11::getDesign($tpl['option_arr']);
$t11_presets = pjTheme11::presets();
$t11_fonts = pjTheme11::fonts();
$t11_shapes = pjTheme11::shapes();
$t11_imgs = pjTheme11::imgShapes();
$t11_fam = array();
foreach($t11_fonts as $f) { $t11_fam[] = $f[2]; }
$t11_color_groups = array(
	array('accent', 'accent_dark', 'on_accent', 'back'),
	array('page', 'card', 'input', 'soft', 'line'),
	array('heading', 'body')
);
?>
<link rel="stylesheet" href="//fonts.googleapis.com/css?family=<?php echo implode('|', $t11_fam);?>&amp;display=swap">
<div class="t11-admin" id="t11Admin"
	data-presets="<?php echo htmlspecialchars(json_encode($t11_presets), ENT_QUOTES, 'UTF-8');?>"
	data-fits="<?php echo htmlspecialchars(json_encode(pjTheme11::imgFits()), ENT_QUOTES, 'UTF-8');?>"
	data-imgs="<?php echo htmlspecialchars(json_encode($t11_imgs), ENT_QUOTES, 'UTF-8');?>"
	data-shapes="<?php echo htmlspecialchars(json_encode($t11_shapes), ENT_QUOTES, 'UTF-8');?>"
	data-fonts="<?php echo htmlspecialchars(json_encode(array_map(function($f){ return $f[1]; }, $t11_fonts)), ENT_QUOTES, 'UTF-8');?>"
	data-vars="<?php echo htmlspecialchars(json_encode(pjTheme11::cssVarMap()), ENT_QUOTES, 'UTF-8');?>">
	<p class="t11-admin-desc"><?php __('lblTheme11DesignDesc');?></p>

	<div class="t11-layout">
		<div class="t11-controls">
			<section class="t11-sec">
				<h4><?php __('lblTheme11Palette');?></h4>
				<div class="t11-pal">
					<?php foreach($t11_presets as $key => $p) { ?>
						<button type="button" class="t11-pal-btn<?php echo $t11_design['palette'] == $key ? ' on' : NULL;?>" data-pal="<?php echo $key;?>">
							<span class="t11-strip"><b style="background:<?php echo $p['page'];?>"></b><b style="background:<?php echo $p['accent'];?>"></b><b style="background:<?php echo $p['on_accent'];?>"></b><b style="background:<?php echo $p['heading'];?>"></b></span>
							<span class="t11-pal-name"><?php __('lblTheme11Pal_' . $key);?></span>
						</button>
					<?php } ?>
				</div>
			</section>

			<section class="t11-sec">
				<h4><?php __('lblTheme11Colors');?></h4>
				<?php foreach($t11_color_groups as $group) { ?>
					<div class="t11-colors">
						<?php foreach($group as $key) { ?>
							<label class="t11-color">
								<input type="color" data-c="<?php echo $key;?>" value="<?php echo strtolower($t11_design['colors'][$key]);?>">
								<span class="t11-color-txt"><span><?php __('lblTheme11C_' . $key);?></span><code><?php echo strtoupper($t11_design['colors'][$key]);?></code></span>
							</label>
						<?php } ?>
					</div>
				<?php } ?>
			</section>

			<section class="t11-sec">
				<h4><?php __('lblTheme11Font');?></h4>
				<div class="t11-fonts">
					<?php foreach($t11_fonts as $key => $f) { ?>
						<label class="t11-font<?php echo $t11_design['font'] == $key ? ' on' : NULL;?>">
							<input type="radio" name="t11_font" value="<?php echo $key;?>"<?php echo $t11_design['font'] == $key ? ' checked="checked"' : NULL;?>>
							<span class="t11-font-aa" style="font-family:<?php echo $f[1];?>,sans-serif">Aa</span>
							<span class="t11-font-name"><?php echo $f[0];?></span>
						</label>
					<?php } ?>
				</div>
			</section>

			<div class="t11-two">
				<section class="t11-sec">
					<h4><?php __('lblTheme11Shape');?></h4>
					<div class="t11-seg">
						<?php foreach($t11_shapes as $key => $r) { ?>
							<label class="<?php echo $t11_design['shape'] == $key ? 'on' : NULL;?>">
								<input type="radio" name="t11_shape" value="<?php echo $key;?>"<?php echo $t11_design['shape'] == $key ? ' checked="checked"' : NULL;?>>
								<i class="t11-corner" style="border-top-left-radius:<?php echo $key == 'round' ? '14px' : ($key == 'soft' ? '8px' : '1px');?>"></i>
								<?php __('lblTheme11Shape_' . $key);?>
							</label>
						<?php } ?>
					</div>
				</section>
				<section class="t11-sec">
					<h4><?php __('lblTheme11Border');?></h4>
					<div class="t11-seg">
						<?php foreach(array('0px' => '0', '1px' => '1', '2px' => '2') as $val => $k) { ?>
							<label class="<?php echo $t11_design['bw'] == $val ? 'on' : NULL;?>">
								<input type="radio" name="t11_bw" value="<?php echo $val;?>"<?php echo $t11_design['bw'] == $val ? ' checked="checked"' : NULL;?>>
								<i class="t11-line" style="border-top-width:<?php echo $k == '0' ? '0' : $val;?>"></i>
								<?php __('lblTheme11Bw_' . $k);?>
							</label>
						<?php } ?>
					</div>
				</section>
			</div>
			<section class="t11-sec">
				<h4><?php __('lblTheme11Img');?></h4>
				<div class="t11-seg">
					<?php foreach($t11_imgs as $key => $r) { ?>
						<label class="<?php echo $t11_design['img'] == $key ? 'on' : NULL;?>">
							<input type="radio" name="t11_img" value="<?php echo $key;?>"<?php echo $t11_design['img'] == $key ? ' checked="checked"' : NULL;?>>
							<i class="t11-corner" style="border-top-left-radius:<?php echo $key == 'pill' ? '14px' : ($key == 'rounded' ? '8px' : '1px');?>"></i>
							<?php __('lblTheme11Img_' . $key);?>
						</label>
					<?php } ?>
				</div>
			</section>
			<section class="t11-sec">
				<h4><?php __('lblTheme11Fit');?></h4>
				<div class="t11-seg">
					<?php foreach(array('contain', 'cover') as $key) { ?>
						<label class="<?php echo $t11_design['fit'] == $key ? 'on' : NULL;?>">
							<input type="radio" name="t11_fit" value="<?php echo $key;?>"<?php echo $t11_design['fit'] == $key ? ' checked="checked"' : NULL;?>>
							<?php __('lblTheme11Fit_' . $key);?>
						</label>
					<?php } ?>
				</div>
			</section>
		</div>

		<aside class="t11-side">
			<div class="t11-live" id="t11Live">
				<div class="t11-live-steps"><span class="done">&#10003;</span><i></i><span class="on">2</span><i></i><span>3</span><i></i><span>4</span></div>
				<div class="t11-live-card">
					<div class="t11-live-img"><svg class="t11-live-car" viewBox="0 0 120 60" aria-hidden="true"><path d="M14 40 L22 24 Q24 20 30 20 H78 Q84 20 88 25 L100 38 Q106 40 106 46 V48 H14 Z" fill="none" stroke="currentColor" stroke-width="4" stroke-linejoin="round"/><circle cx="36" cy="48" r="7" fill="currentColor"/><circle cx="86" cy="48" r="7" fill="currentColor"/></svg><span class="t11-live-price"><em><?php __('front_total');?></em><b><?php echo pjCurrency::formatPrice(85);?></b></span></div>
					<div class="t11-live-body">
						<strong><?php __('front_select_vehicle_type');?></strong>
						<div class="t11-live-chips"><span><?php __('front_passengers');?> 4</span><span>45'</span></div>
						<div class="t11-live-times"><span>08:00</span><span class="sel">10:00</span><span>13:00</span></div>
						<div class="t11-live-total"><span><?php __('front_total');?></span><b><?php echo pjCurrency::formatPrice(121);?></b></div>
						<div class="t11-live-btns"><span class="back"><?php __('front_btn_back');?></span><span class="go"><?php __('front_btn_checkout');?></span></div>
					</div>
				</div>
			</div>
		</aside>
	</div>

	<div class="t11-admin-actions">
		<input type="button" class="btn btn-primary" id="t11Save" value="<?php __('lblTheme11Save', false, true);?>">
		<input type="button" class="btn btn-secondary" id="t11Reset" value="<?php __('lblTheme11Reset', false, true);?>">
		<span class="t11-admin-msg" id="t11Msg" style="display:none"><?php __('lblTheme11Saved');?></span>
	</div>
</div>
