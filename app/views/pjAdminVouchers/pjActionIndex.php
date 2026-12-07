<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-sm-12">
        <div class="row">
            <div class="col-sm-10">
                <h2><?php __('infoVouchersTitle', false, true);?></h2>
            </div>
        </div><!-- /.row -->

        <p class="m-b-none"><i class="fa fa-info-circle"></i> <?php __('infoVouchersDesc', false, true);?></p>
    </div><!-- /.col-md-12 -->
</div>

<div class="row wrapper wrapper-content animated fadeInRight">
    <div class="col-lg-12">
    	<?php
    	$error_code = $controller->_get->toString('err');
    	$v_msgs = array(
    	    'AV01' => array('success', 'lblVoucherMsgAdded'),
    	    'AV02' => array('danger', 'lblVoucherMsgAddFail'),
    	    'AV05' => array('success', 'lblVoucherMsgUpdated'),
    	    'AV06' => array('danger', 'lblVoucherMsgUpdateFail'),
    	    'AV08' => array('danger', 'lblVoucherMsgNotFound')
    	);
    	if (!empty($error_code) && isset($v_msgs[$error_code]))
    	{
    	    ?>
    	    <div class="alert alert-<?php echo $v_msgs[$error_code][0];?>">
    	    	<i class="fa fa-<?php echo $v_msgs[$error_code][0] == 'success' ? 'check' : 'exclamation-triangle';?> m-r-xs"></i>
    	    	<?php __($v_msgs[$error_code][1]); ?>
    	    </div>
    	    <?php
    	}
    	?>
        <div class="ibox float-e-margins">
            <div class="ibox-content">
                <div class="row m-b-md">
                    <div class="col-md-4">
                    	<?php
                    	if(pjAuth::factory('pjAdminVouchers', 'pjActionCreate')->hasAccess())
                    	{
                        	?>
                        	<a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminVouchers&amp;action=pjActionCreate" class="btn btn-primary"><?php __('btnAddVoucher'); ?></a>
                        	<?php
                    	}
                        ?>
                    </div><!-- /.col-md-6 -->

                    <div class="col-md-4 col-sm-8">
                        <form action="" method="get" class="form-horizontal frm-filter">
                            <div class="input-group">
                                <input type="text" name="q" placeholder="<?php __('plugin_base_btn_search', false, true); ?>" class="form-control">
                                <div class="input-group-btn">
                                    <button class="btn btn-primary" type="submit">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div><!-- /.col-md-3 -->
                    <div class="col-md-4 col-sm-4 text-right">
                    	<?php $filter = __('filter', true, false); ?>
                    	<div class="btn-group" role="group">
                    		<a href="#" class="btn btn-default btn-filter btn-all" data-column="status" data-value=""><?php __('lblAll'); ?></a>
                    		<a href="#" class="btn btn-default btn-filter" data-column="status" data-value="T"><?php echo $filter['active']; ?></a>
                    		<a href="#" class="btn btn-default btn-filter" data-column="status" data-value="F"><?php echo $filter['inactive']; ?></a>
                    	</div>
                    </div>
                </div><!-- /.row -->
				
				<div id="grid"></div>
            </div>
        </div>
    </div><!-- /.col-lg-12 -->
</div>

<script type="text/javascript">
var pjGrid = pjGrid || {};
pjGrid.queryString = "";
pjGrid.hasUpdate = <?php echo pjAuth::factory('pjAdminVouchers', 'pjActionUpdate')->hasAccess() ? 'true' : 'false';?>;
pjGrid.hasDeleteSingle = <?php echo pjAuth::factory('pjAdminVouchers', 'pjActionDeleteVoucher')->hasAccess() ? 'true' : 'false';?>;
pjGrid.hasDeleteMulti = <?php echo pjAuth::factory('pjAdminVouchers', 'pjActionDeleteVoucherBulk')->hasAccess() ? 'true' : 'false';?>;
pjGrid.hasStatus = <?php echo pjAuth::factory('pjAdminVouchers', 'pjActionStatusVoucher')->hasAccess() ? 'true' : 'false';?>;
var myLabel = myLabel || {};
myLabel.code = <?php x__encode('lblVoucherCode'); ?>;
myLabel.discount = <?php x__encode('lblVoucherDiscount'); ?>;
myLabel.valid = <?php x__encode('lblVoucherValid'); ?>;
myLabel.lines = <?php x__encode('lblVoucherLines'); ?>;
myLabel.status = <?php x__encode('lblStatus'); ?>;
myLabel.active = <?php echo json_encode($filter['active']); ?>;
myLabel.inactive = <?php echo json_encode($filter['inactive']); ?>;
myLabel.revert_status = <?php x__encode('revert_status'); ?>;
myLabel.delete_selected = <?php x__encode('delete_selected'); ?>;
myLabel.delete_confirmation = <?php x__encode('delete_confirmation'); ?>;
</script>
