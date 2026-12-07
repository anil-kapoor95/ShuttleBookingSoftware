<?php
if (empty($tpl['arr']['merchant_id']))
{
	/* no PayPal client ID for the current mode: the PayPal buttons could never load */
	error_log('pjPaypalExpress: client id is empty for ' . ((int) $tpl['arr']['is_test_mode'] === 1 ? 'sandbox' : 'live') . ' mode');
	?><!--PJ_PAY_ERROR--><p class="text-danger text-center pjSbsPayError"><?php __('front_err_payment'); ?></p><?php
	return;
}
?>
<div id="paypal-button-container"></div>

<script>
(function () {
	
	function loadScript(url, callback) {
		var script = document.createElement("script");
		script.type = "text/javascript";
		script.async = true;
		if (script.readyState) {
			script.onreadystatechange = function () {
				if (script.readyState == "loaded" || script.readyState == "complete") {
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
		script.onerror = function () {
			if (callback && typeof callback === "function") {
				callback();
			}
		};
		script.src = url;
		(document.getElementsByTagName("head")[0] || document.getElementsByTagName("body")[0]).appendChild(script);
	}
	
	function showPayError() {
		var node = document.getElementById("paypal-button-container");
		if (node && !node.getAttribute("data-err")) {
			node.setAttribute("data-err", "1");
			var p = document.createElement("p");
			p.className = "text-danger text-center pjSbsPayError";
			p.appendChild(document.createTextNode(<?php echo json_encode(__('front_err_payment', true)); ?>));
			node.appendChild(p);
		}
	}

	function paypalCallback() {
		if (!window.paypal) {
			showPayError();
			return;
		}
		paypal.Buttons({
			onError: function (err) {
				showPayError();
			},
			// Set up the transaction
			createOrder: function(data, actions) {
				return actions.order.create({
					purchase_units: [{
						amount: {
							value: "<?php echo $tpl['arr']['amount']; ?>"
						}
					}]
				});
			},
			// Finalize the transaction
			onApprove: function(data, actions) {
				
				return actions.order.capture().then(function(details) {

					var node = document.getElementById("paypal-button-container");
					if (node.parentNode) {
						node.parentNode.removeChild(node);
					}
					
					// Show a success message to the buyer

					var fd;
					
					if (window.FormData) {
						fd = new FormData();
						fd.append("orderID", data.orderID);
						fd.append("payerID", data.payerID);
					} else {
						fd = "orderID=" + encodeURIComponent(data.orderID) + "&payerID=" + encodeURIComponent(data.payerID);
					}
					
					if (window.fetch) {
						
						return fetch("<?php echo @$tpl['arr']['notify_url']; ?>", {
							method: "POST",
							mode: "cors",
							redirect: "manual",
							body: fd
						}).then(function(response) {
							return response.text();
						}).then(function(text) {
							window.location.href = "<?php echo @$tpl['arr']['return_url']; ?>";
						});

					} else {

						var xhr = new XMLHttpRequest();
						xhr.open("POST", "<?php echo @$tpl['arr']['notify_url']; ?>", true);
						xhr.onload = function(e) {
							if (this.status == 200) {
								window.location.href = "<?php echo @$tpl['arr']['return_url']; ?>";
							}
						};
						xhr.send(fd)
					}
				});
			}
		}).render("#paypal-button-container");
	}

	if (!window.paypal) {
		loadScript("https://www.paypal.com/sdk/js?client-id=<?php echo @$tpl['arr']['merchant_id']; ?>&currency=<?php echo @$tpl['arr']['currency_code']; ?>", paypalCallback);
	} else {
		paypalCallback();
	}
})();
</script>