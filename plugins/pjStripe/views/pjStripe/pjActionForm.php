<?php
if (empty($tpl['session_id']))
{
	/* the Checkout Session could not be created (see php_error_log): say so instead of staying on "Redirecting..." */
	?><!--PJ_PAY_ERROR--><p class="text-danger text-center pjSbsPayError"><?php __('front_err_payment'); ?></p><?php
	return;
}
?>
<script>
(function () {
	function loadScript(url, callback) {
	    var script = document.createElement("script");
	    script.type = "text/javascript";
	    script.async = true;
	    if (script.readyState) {
	        script.onreadystatechange = function () {
	            if (script.readyState === "loaded" || script.readyState === "complete") {
	                script.onreadystatechange = null;
	                if (callback && typeof callback === "function") {
	                    callback();
	                }
	            }
	        };
	    } else {
	        script.onload = function () {
	            if (callback && typeof callback === "function") {
	                callback();
	            }
	        };
	    }
	    script.src = url;
	    (document.getElementsByTagName('head')[0] || document.getElementsByTagName('body')[0]).appendChild(script);
	}

	function showPayError() {
		var p = document.createElement('p');
		p.className = 'text-danger text-center pjSbsPayError';
		p.appendChild(document.createTextNode(<?php echo json_encode(__('front_err_payment', true)); ?>));
		var s = document.currentScript;
		var box = document.querySelector('.pjSbs-body .text-center');
		if (box) { box.appendChild(p); }
	}

	function stripeCallback() {
		try {
			var stripe = Stripe('<?php echo pjSanitize::html(@$tpl['arr']['public_key']); ?>');
			stripe.redirectToCheckout({
				sessionId: '<?php echo @$tpl['session_id']; ?>'
			}).then(function (result) {
				if (result && result.error) { showPayError(); }
			});
		} catch (e) {
			showPayError();
		}
	}

<?php if (!empty($tpl['checkout_url'])) { ?>
	/* Stripe gives the hosted Checkout address with the session: go there directly (Stripe.js redirectToCheckout is no longer available in current Stripe.js) */
	window.location.href = <?php echo json_encode($tpl['checkout_url']); ?>;
	return;
<?php } ?>
	if (!window.Stripe) {
		loadScript('https://js.stripe.com/v3/', stripeCallback);
	} else {
		stripeCallback();
	}
})();
</script>