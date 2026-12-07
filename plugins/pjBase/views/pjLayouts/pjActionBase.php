<!doctype html>
<html>
	<head>
		<meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title><?php __('script_name') ?> by PHPJabbers.com</title>
        <?php if (!in_array(isset($_GET['controller']) ? $_GET['controller'] : '', array('pjFront', 'pjFrontEnd', 'pjFrontPublic', 'pjFrontClient', 'pjCron'))): ?>
        <meta name="csrf-token" content="<?php echo pjAppController::getCsrfToken(); ?>" />
        <?php endif; ?>
        <?php
        $cnt = count($controller->getCss());
        foreach ($controller->getCss() as $i => $css)
        {
        	echo '<link rel="stylesheet" href="'.(isset($css['remote']) && $css['remote'] ? NULL : PJ_INSTALL_URL).$css['path'].$css['file'].'">';
        	echo "\n";
        	if ($i < $cnt - 1)
        	{
        		echo "\t";
        	}
        }
        ?>
	</head>
	<body>
		<div id="wrapper">
			<?php require dirname(__FILE__) . '/elements/menu-left.php'; ?>
			<div id="page-wrapper" class="gray-bg dashbard-1">
    			<?php
    			require dirname(__FILE__) . '/elements/menu-top.php'; 
    			
    			require $content_tpl;
    			
    			include dirname(__FILE__) . '/elements/footer-default.php'; 
    			?>
    		</div>
		</div><!-- #wrapper -->
		<?php 
    	$cnt = count($controller->getJs());
    	foreach ($controller->getJs() as $i => $js)
    	{
    		$_pj_remote = isset($js['remote']) && $js['remote'];
    		$_pj_fs = rtrim(PJ_INSTALL_PATH, '/\\') . '/' . ltrim($js['path'].$js['file'], '/');
    		$_pj_ver = (!$_pj_remote && @file_exists($_pj_fs)) ? '?v=' . @filemtime($_pj_fs) : '';
    		echo '<script src="'.($_pj_remote ? NULL : PJ_INSTALL_URL).$js['path'].$js['file'].$_pj_ver.'"></script>';
    		echo "\n";
    		if ($i < $cnt - 1)
    		{
    			echo "\t";
    		}
    	}
    	?>
		<script>
		/* no field may contain only spaces / invisible characters: such a form is not submitted */
		(function () {
			var MSG = <?php echo json_encode(__('tr_err_whitespace', true)); ?>;
			var BLANK = /^[\s\u00a0\u1680\u2000-\u200f\u2028\u2029\u202f\u205f\u2060\u3000\ufeff]+$/;
			function bad(el) {
				return el.value && BLANK.test(el.value) && !el.disabled && el.type !== 'hidden' && !el.readOnly;
			}
			document.addEventListener('submit', function (e) {
				var form = e.target, first = null, els = form.querySelectorAll('input[type=text],input[type=email],input[type=tel],input[type=password],input[type=search],input:not([type]),textarea');
				for (var i = 0; i < form.querySelectorAll('.pj-ws-err').length; i++) { form.querySelectorAll('.pj-ws-err')[i].remove(); }
				for (var j = 0; j < els.length; j++) {
					if (bad(els[j])) {
						var m = document.createElement('div');
						m.className = 'pj-ws-err text-danger';
						m.style.cssText = 'color:#a94442;font-size:12px;margin-top:4px;clear:both';
						m.textContent = MSG;
						var anchor = els[j].closest('.input-group') || els[j];
						anchor.parentNode.insertBefore(m, anchor.nextSibling);
						els[j].style.borderColor = '#a94442';
						if (!first) { first = els[j]; }
					}
				}
				if (first) {
					e.preventDefault();
					e.stopImmediatePropagation();
					first.focus();
				}
			}, true);
			document.addEventListener('blur', function (e) {
				var el = e.target;
				if (el && el.tagName && /^(INPUT|TEXTAREA)$/.test(el.tagName) && el.type !== 'password' && el.type !== 'hidden' && el.value && !BLANK.test(el.value)) {
					var t = el.value.replace(/^[\s\u00a0\u3000\u200b\ufeff]+|[\s\u00a0\u3000\u200b\ufeff]+$/g, '');
					if (t !== el.value && /^(text|email|tel|search)?$/.test(el.type)) { el.value = t; }
				}
			}, true);
		})();
		</script>
	</body>
</html>