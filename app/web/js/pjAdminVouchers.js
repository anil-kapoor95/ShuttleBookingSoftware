var jQuery_1_8_2 = jQuery_1_8_2 || $.noConflict();
(function ($, undefined) {
	$(function () {
		"use strict";
		var $frmCreate = $("#frmCreateVoucher"),
			$frmUpdate = $("#frmUpdateVoucher"),
			$frm = $frmCreate.length > 0 ? $frmCreate : $frmUpdate,
			validate = ($.fn.validate !== undefined),
			datagrid = ($.fn.datagrid !== undefined),
			$grid = null;
		
		if ($frm.length > 0) {
			// vehicles: empty selection = every vehicle
			var $lines = $("#line_id"), $allLines = $("#vchAllLines");
			function syncAllLines() {
				$allLines.toggleClass("active", !($lines.val() || []).length);
			}
			if ($.fn.select2 !== undefined) {
				$lines.select2({placeholder: $lines.data("placeholder"), allowClear: true, width: "100%", closeOnSelect: false});
			}
			$lines.on("change", syncAllLines);
			$allLines.on("click", function () {
				$lines.val(null).trigger("change");
			});
			syncAllLines();
			// picking every vehicle one by one means "all vehicles" (also new ones added later)
			$frm.on("submit", function () {
				var sel = $lines.val() || [];
				if (sel.length > 0 && sel.length === $lines.find("option").length) {
					$lines.val(null);
				}
			});
			
			// show only the date / weekday fields that belong to the chosen validity
			function toggleValid() {
				var valid = $("#valid").val();
				$(".vch-row").hide();
				$(".vch-" + valid).show();
			}
			$("#valid").on("change", toggleValid);
			toggleValid();
			
			// percentage: max 100 and an optional cap; fixed amount: no cap
			function setType() {
				var pct = $("#type").val() === "percent";
				$("#vchSuffix").text(pct ? "%" : myLabel.currency);
			}
			$("#type").on("change", setType);
			setType();
			
			$("#code").on("input blur", function () {
				this.value = this.value.toUpperCase().replace(/\s+/g, "");
			});
			$("#btnGenerateCode").on("click", function () {
				var chars = "ABCDEFGHJKLMNPQRSTUVWXYZ23456789", code = "";
				for (var i = 0; i < 8; i++) {
					code += chars.charAt(Math.floor(Math.random() * chars.length));
				}
				$("#code").val(code).trigger("blur");
				if (validate) { $("#code").valid(); }
			});
			
			if (validate) {
				$.validator.addMethod("vchRange", function (value, element) {
					var valid = $("#valid").val(), df = $("#date_from").val(), dt = $("#date_to").val(), tf = $("#time_from").val(), tt = $("#time_to").val();
					if (!tf || !tt) { return true; }
					if (valid === "period") {
						if (!df || !dt) { return true; }
						return (dt + " " + tt) > (df + " " + tf);
					}
					return tt >= tf;
				});
				$.validator.addMethod("vchMax", function (value, element) {
					if ($("#type").val() !== "percent") { return true; }
					return parseFloat(String(value).replace(",", ".")) <= 100;
				});
				$.validator.addMethod("vchMoney", function (value, element) {
					return this.optional(element) || /^\d+([.,]\d{1,2})?$/.test($.trim(value)) && parseFloat(String(value).replace(",", ".")) > 0;
				}, "!");
				$.validator.addMethod("vchCount", function (value, element) {
					return this.optional(element) || /^[1-9]\d*$/.test($.trim(value));
				}, "!");
				$frm.validate({
					rules: {
						code: {
							required: true,
							remote: "index.php?controller=pjAdminVouchers&action=pjActionCheckCode" + ($frmUpdate.length > 0 ? "&id=" + $frmUpdate.find("input[name='id']").val() : "")
						},
						discount: {
							required: true,
							number: true,
							min: 0.01,
							vchMax: true
						},
						date_from: {
							required: function () { return $("#valid").val() !== "recurring"; }
						},
						date_to: {
							required: function () { return $("#valid").val() === "period"; },
							vchRange: true
						},
						time_to: {
							vchRange: true
						},
						min_amount: {vchMoney: true},
						max_discount: {vchMoney: true},
						usage_limit: {vchCount: true},
						per_customer_limit: {vchCount: true}
					},
					messages: {
						discount: {
							vchMax: $("#discount").attr("data-msg-max")
						},
						time_to: {
							vchRange: $("#time_to").attr("data-msg-range")
						},
						date_to: {
							vchRange: $("#date_to").attr("data-msg-range")
						}
					},
					errorPlacement: function (error, element) {
						error.insertAfter(element.closest(".input-group").length ? element.closest(".input-group") : element);
					},
					onkeyup: false,
					errorElement: "em",
					errorClass: "text-danger",
					ignore: ":hidden:not(select[multiple])"
				});
			}
		}
		
		if ($("#grid").length > 0 && datagrid) {
			var buttonOpts = [], actionOptions = [];
			if (pjGrid.hasUpdate) {
				buttonOpts.push({type: "edit", url: "index.php?controller=pjAdminVouchers&action=pjActionUpdate&id={:id}"});
			}
			if (pjGrid.hasDeleteSingle) {
				buttonOpts.push({type: "delete", url: "index.php?controller=pjAdminVouchers&action=pjActionDeleteVoucher&id={:id}", beforeShow: function (row) { return parseInt(row.in_use, 10) === 0; }});
			}
			if (pjGrid.hasDeleteMulti) {
				actionOptions.push({text: myLabel.delete_selected, url: "index.php?controller=pjAdminVouchers&action=pjActionDeleteVoucherBulk", render: true, confirmation: myLabel.delete_confirmation});
			}
			if (pjGrid.hasStatus) {
				actionOptions.push({text: myLabel.revert_status, url: "index.php?controller=pjAdminVouchers&action=pjActionStatusVoucher", render: true});
			}
			$grid = $("#grid").datagrid({
				buttons: buttonOpts,
				columns: [{text: myLabel.code, type: "text", sortable: true, editable: false},
				          {text: myLabel.discount, type: "text", sortable: true, editable: false},
				          {text: myLabel.valid, type: "text", sortable: true, editable: false},
				          {text: myLabel.lines, type: "text", sortable: false, editable: false},
				          {text: myLabel.status, type: "toggle", sortable: true, editable: pjGrid.hasUpdate, positiveLabel: myLabel.active, positiveValue: "T", negativeLabel: myLabel.inactive, negativeValue: "F"}],
				dataUrl: "index.php?controller=pjAdminVouchers&action=pjActionGetVoucher",
				dataType: "json",
				fields: ['code', 'discount', 'valid', 'lines', 'status'],
				paginator: {
					actions: actionOptions,
					gotoPage: true,
					paginate: true,
					total: true,
					rowCount: true
				},
				saveUrl: "index.php?controller=pjAdminVouchers&action=pjActionSaveVoucher&id={:id}",
				select: {
					field: "id",
					name: "record[]",
					cellClass: 'cell-width-2'
				}
			});
		}
		
		$(document).on("click", ".btn-filter", function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			if (!$grid) { return false; }
			var $this = $(this),
				content = $grid.datagrid("option", "content"),
				cache = $grid.datagrid("option", "cache");
			$this.addClass("active").siblings().removeClass("active");
			cache.status = $this.data("value");
			$grid.datagrid("option", "cache", cache);
			$grid.datagrid("load", "index.php?controller=pjAdminVouchers&action=pjActionGetVoucher", "code", "ASC", content.page, content.rowCount);
			return false;
		}).on("submit", ".frm-filter", function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			if (!$grid) { return false; }
			var $this = $(this),
				content = $grid.datagrid("option", "content"),
				cache = $grid.datagrid("option", "cache");
			$.extend(cache, {
				q: $this.find("input[name='q']").val()
			});
			$grid.datagrid("option", "cache", cache);
			$grid.datagrid("load", "index.php?controller=pjAdminVouchers&action=pjActionGetVoucher", "code", "ASC", content.page, content.rowCount);
			return false;
		});
	});
})(jQuery_1_8_2);
