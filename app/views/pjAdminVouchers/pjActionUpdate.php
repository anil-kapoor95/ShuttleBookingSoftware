<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-sm-12">
        <div class="row">
            <div class="col-sm-12">
                <h2><?php __('infoUpdateVoucherTitle');?></h2>
                <ol class="breadcrumb">
					<li><a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminVouchers&amp;action=pjActionIndex"><?php __('menuVouchers'); ?></a></li>
					<li class="active"><strong><?php __('infoUpdateVoucherTitle');?></strong></li>
				</ol>
            </div>
        </div>
        <p class="m-b-none"><i class="fa fa-info-circle"></i> <?php __('infoUpdateVoucherDesc'); ?></p>
    </div>
</div>

<div class="row wrapper wrapper-content animated fadeInRight">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
			<form action="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminVouchers&amp;action=pjActionUpdate" method="post" id="frmUpdateVoucher" class="form pj-form" autocomplete="off">
				<input type="hidden" name="voucher_update" value="1" />
				<input type="hidden" name="csrf_token" value="<?php echo pjAppController::getCsrfToken(); ?>" />
				<input type="hidden" name="id" value="<?php echo (int) $tpl['arr']['id']; ?>" />
				<?php include dirname(__FILE__) . '/elements/form.php'; ?>
			</form>
        </div>
    </div>
</div>
