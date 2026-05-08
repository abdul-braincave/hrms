<?php $role_resources_ids = $this->Xin_model->user_role_resource(); ?>

<?php
$session = $this->session->userdata('username');
$theme = $this->Xin_model->read_theme_info(1);
$user_info = $this->Xin_model->read_user_info($session['user_id']);

$role_user = $this->Xin_model->read_user_role_info($session['user_id']);
if (!is_null($role_user)) {
    $role_resources_ids = explode(',', $role_user[0]->role_resources);
} else {
    $role_resources_ids = explode(',', 0);
}

if ($theme[0]->sub_menu_icons != '') {
    $submenuicon = $theme[0]->sub_menu_icons;
} else {
    $submenuicon = 'fa-circle-o';
}
?>

<div class="row">
    <div class="col-md-6">

        <div class="box">
            <div class="box-header with-border">
                <h3 class="box-title">Finance Reporting</h3>
            </div>

            <div class="box-body">
                <table class="table table-bordered">

                    <tbody>

                        <!-- <tr>
                            <td>1.</td>

                            <td>
                                <a href="<?php echo site_url('admin/finance_reporting/bank_report'); ?>" >
                                    <i class="fa <?php echo $submenuicon; ?>"></i>
                                    Bank Report
                                </a>
                            </td>

                            <td>
                                <span data-toggle="tooltip" title="Active">
                                    <button type="button" class="btn btn-success btn-xs">
                                        <span class="fa fa-check-circle"></span>
                                    </button>
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td>2.</td>

                            <td>
                                <a href="<?php echo site_url('admin/finance_reporting/expense_report'); ?>">
                                    <i class="fa <?php echo $submenuicon; ?>"></i>
                                    Expense Report
                                </a>
                            </td>

                            <td>
                                <button class="btn btn-success btn-xs">
                                    <span class="fa fa-check-circle"></span>
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td>3.</td>

                            <td>
                                <a href="<?php echo site_url('admin/finance_reporting/income_report'); ?>">
                                    <i class="fa <?php echo $submenuicon; ?>"></i>
                                    Income Report
                                </a>
                            </td>

                            <td>
                                <button class="btn btn-success btn-xs">
                                    <span class="fa fa-check-circle"></span>
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td>4.</td>

                            <td>
                                <a href="<?php echo site_url('admin/finance_reporting/transfer_report'); ?>">
                                    <i class="fa <?php echo $submenuicon; ?>"></i>
                                    Transfer Report
                                </a>
                            </td>

                            <td>
                                <button class="btn btn-success btn-xs">
                                    <span class="fa fa-check-circle"></span>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>5.</td>

                            <td>
                                <a href="<?php echo site_url('admin/finance_reporting/balance_sheet'); ?>">
                                    <i class="fa <?php echo $submenuicon; ?>"></i>
                                    Balance Sheet
                                </a>
                            </td>

                            <td>
                                <button class="btn btn-success btn-xs">
                                    <span class="fa fa-check-circle"></span>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>6.</td>

                            <td>
                                <a href="<?php echo site_url('admin/finance_reporting/fiscal_report'); ?>">
                                    <i class="fa <?php echo $submenuicon; ?>"></i>
                                    Fiscal Report
                                </a>
                            </td>

                            <td>
                                <button class="btn btn-success btn-xs">
                                    <span class="fa fa-check-circle"></span>
                                </button>
                            </td>
                        </tr> -->


                        <?php if (in_array('87', $role_resources_ids)) { ?>
                            <tr>
                                <td>1.</td>
                                <td>
                                    <a href="<?php echo site_url('admin/finance_reporting/bank_report'); ?>" target="_blank">
                                        <i class="fa <?php echo $submenuicon; ?>"></i> Bank Report
                                    </a>
                                </td>
                                <td>
                                    <span data-toggle="tooltip" data-placement="top" title="Active">
                                        <button type="button" class="btn icon-btn btn-xs btn-success active-lang mr-1">
                                            <span class="fa fa-check-circle"></span>
                                        </button>
                                    </span>
                                </td>
                            </tr>
                        <?php } ?>

                        <?php if (in_array('118', $role_resources_ids)) { ?>
                            <tr>
                                <td>2.</td>
                                <td>
                                    <a href="<?php echo site_url('admin/finance_reporting/esi_report'); ?>" target="_blank">
                                        <i class="fa <?php echo $submenuicon; ?>"></i> ESI Report
                                    </a>
                                </td>
                                <td>
                                    <span data-toggle="tooltip" data-placement="top" title="Active">
                                        <button type="button" class="btn icon-btn btn-xs btn-success active-lang mr-1">
                                            <span class="fa fa-check-circle"></span>
                                        </button>
                                    </span>
                                </td>
                            </tr>
                        <?php } ?>

                        <?php if (in_array('119', $role_resources_ids)) { ?>
                            <tr>
                                <td>3.</td>
                                <td>
                                    <a href="<?php echo site_url('admin/finance_reporting/pf_report'); ?>" target="_blank">
                                        <i class="fa <?php echo $submenuicon; ?>"></i> PF Report
                                    </a>
                                </td>
                                <td>
                                    <span data-toggle="tooltip" data-placement="top" title="Active">
                                        <button type="button" class="btn icon-btn btn-xs btn-success active-lang mr-1">
                                            <span class="fa fa-check-circle"></span>
                                        </button>
                                    </span>
                                </td>
                            </tr>
                        <?php } ?>

                        <?php if (in_array('120', $role_resources_ids)) { ?>
                            <tr>
                                <td>4.</td>
                                <td>
                                    <a href="<?php echo site_url('admin/finance_reporting/pt_report'); ?>" target="_blank">
                                        <i class="fa <?php echo $submenuicon; ?>"></i> PT Report
                                    </a>
                                </td>
                                <td>
                                    <span data-toggle="tooltip" data-placement="top" title="Active">
                                        <button type="button" class="btn icon-btn btn-xs btn-success active-lang mr-1">
                                            <span class="fa fa-check-circle"></span>
                                        </button>
                                    </span>
                                </td>
                            </tr>
                        <?php } ?>

                        <?php if (in_array('121', $role_resources_ids)) { ?>
                            <tr>
                                <td>5.</td>
                                <td>
                                    <a href="<?php echo site_url('admin/finance_reporting/tds_report'); ?>" target="_blank">
                                        <i class="fa <?php echo $submenuicon; ?>"></i> TDS Report
                                    </a>
                                </td>
                                <td>
                                    <span data-toggle="tooltip" title="Active">
                                        <button type="button" class="btn icon-btn btn-xs btn-success">
                                            <span class="fa fa-check-circle"></span>
                                        </button>
                                    </span>
                                </td>
                            </tr>
                        <?php } ?>

                        <?php if (in_array('122', $role_resources_ids)) { ?>
                            <tr>
                                <td>6.</td>
                                <td>
                                    <a href="<?php echo site_url('admin/finance_reporting/balance_sheet'); ?>" target="_blank">
                                        <i class="fa <?php echo $submenuicon; ?>"></i> Balance Sheet
                                    </a>
                                </td>
                                <td>
                                    <span data-toggle="tooltip" title="Active">
                                        <button type="button" class="btn icon-btn btn-xs btn-success">
                                            <span class="fa fa-check-circle"></span>
                                        </button>
                                    </span>
                                </td>
                            </tr>
                        <?php } ?>

                        <?php if (in_array('122', $role_resources_ids)) { ?>
                            <tr>
                                <td>7.</td>
                                <td>
                                    <a href="<?php echo site_url('admin/finance_reporting/profit_loss'); ?>" target="_blank">
                                        <i class="fa <?php echo $submenuicon; ?>"></i> Profit & Loss
                                    </a>
                                </td>
                                <td>
                                    <span data-toggle="tooltip" title="Active">
                                        <button type="button" class="btn icon-btn btn-xs btn-success">
                                            <span class="fa fa-check-circle"></span>
                                        </button>
                                    </span>
                                </td>
                            </tr>
                        <?php } ?>

                        <?php if (in_array('122', $role_resources_ids)) { ?>
                            <tr>
                                <td>8.</td>
                                <td>
                                    <a href="<?php echo site_url('admin/finance_reporting/cash_flow_statement'); ?>" target="_blank">
                                        <i class="fa <?php echo $submenuicon; ?>"></i> Cash Flow Statement
                                    </a>
                                </td>
                                <td>
                                    <span data-toggle="tooltip" title="Active">
                                        <button type="button" class="btn icon-btn btn-xs btn-success">
                                            <span class="fa fa-check-circle"></span>
                                        </button>
                                    </span>
                                </td>
                            </tr>
                        <?php } ?>

                        <?php if (in_array('122', $role_resources_ids)) { ?>
                            <tr>
                                <td>9.</td>
                                <td>
                                    <a href="<?php echo site_url('admin/finance_reporting/fiscal_report'); ?>" target="_blank">
                                        <i class="fa <?php echo $submenuicon; ?>"></i> Fiscal Report
                                    </a>
                                </td>
                                <td>
                                    <span data-toggle="tooltip" title="Active">
                                        <button type="button" class="btn icon-btn btn-xs btn-success">
                                            <span class="fa fa-check-circle"></span>
                                        </button>
                                    </span>
                                </td>
                            </tr>
                        <?php } ?>

                        <?php if (in_array('122', $role_resources_ids)) { ?>
                            <tr>
                                <td>10.</td>
                                <td>
                                    <a href="<?php echo site_url('admin/finance_reporting/budget_report'); ?>" target="_blank">
                                        <i class="fa <?php echo $submenuicon; ?>"></i> Budget Report
                                    </a>
                                </td>
                                <td>
                                    <span data-toggle="tooltip" title="Active">
                                        <button type="button" class="btn icon-btn btn-xs btn-success">
                                            <span class="fa fa-check-circle"></span>
                                        </button>
                                    </span>
                                </td>
                            </tr>
                        <?php } ?>

                        <?php if (in_array('122', $role_resources_ids)) { ?>
                            <tr>
                                <td>11.</td>
                                <td>
                                    <a href="<?php echo site_url('admin/finance_reporting/tax_report'); ?>" target="_blank">
                                        <i class="fa <?php echo $submenuicon; ?>"></i> Tax Report
                                    </a>
                                </td>
                                <td>
                                    <span data-toggle="tooltip" title="Active">
                                        <button type="button" class="btn icon-btn btn-xs btn-success">
                                            <span class="fa fa-check-circle"></span>
                                        </button>
                                    </span>
                                </td>
                            </tr>
                        <?php } ?>

                    </tbody>

                </table>
            </div>

        </div>

    </div>
</div>

<!-- <script>
$(document).ready(function () {

    // hide sidebar
    $('#toggleSidebar').hide();
    $('.sidebar').hide().removeClass('sidebar');

});
</script>

<style>

.page-wrapper{
    margin-left:0 !important;
}

.top-bar{
    left:0 !important;
}

.row{
    margin-left:120px;
}

</style> -->
<script>
    $(document).ready(function() {
        $('#toggleSidebar').hide();
        $('.sidebar').hide().removeClass('sidebar');
    });
</script>
<style>
    .page-wrapper {
        margin-left: 0 !important;
    }

    .top-bar {
        left: 0 !important;
    }
</style>