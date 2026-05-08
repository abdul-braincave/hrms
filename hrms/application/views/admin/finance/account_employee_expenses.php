<style>
    [type="checkbox"]:checked+label:before {
        display: none;
    }

    [type="checkbox"]:checked+label {
        padding-left: 12px;

    }

    [type="checkbox"].filled-in:checked.chk-col-light-blue+label:after {
        display: none;
    }
</style>
<style>
    #add_form {
        height: 100% !Important;
    }
</style>
<?php $session = $this->session->userdata('username'); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>
<?php $role_resources_ids = $this->Xin_model->user_role_resource(); ?>
<?php if (in_array('2902', $role_resources_ids)) { ?>

    <div class="box mb-4 <?php echo $get_animate; ?>">
        <div id="accordion">
            <div class="box-header with-border">
                <h3 class="box-title"><?php echo $this->lang->line('xin_add_new'); ?>
                    Employee Expense</h3>
                <div class="box-tools pull-right"> <a class="text-dark collapsed" data-toggle="collapse" href="#add_form" aria-expanded="false">
                        <button type="button" class="btn btn-xs btn-primary"> <span class="ion ion-md-add"></span>
                            <?php echo $this->lang->line('xin_add_new'); ?></button>
                    </a> </div>
            </div>
            <div id="add_form" class="collapse add-form <?php echo $get_animate; ?>" data-parent="#accordion" style="">
                <div class="box-body">
                    <?php $attributes = array('name' => 'add_payable', 'id' => 'add_payable', 'autocomplete' => 'off'); ?>
                    <?php $hidden = array('user_id' => $session['user_id']); ?>
                    <!-- <?php echo form_open_multipart('admin/payable/add_payable', $attributes, $hidden); ?> -->
                    <div class="form-body">
                        <div class="row">
                            <div class="col-md-9">
                                <label>Description</label>
                                <input type="textarea" name="description" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Category</label>
                                    <select class="form-control" name="category" id="category">
                                        <option value="">Select</option>
                                        <option value="COMM">Communication</option>
                                        <option value="EXP_GEN">Expenses</option>
                                        <option value="FOOD">Meals</option>
                                        <option value="GIFT">Gifts</option>
                                        <option value="MIL">Mileage</option>
                                        <option value="TRANS & ACC">Travel & Accommodation</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Total</label>
                                    <div style="display:flex;">
                                    <input type="text" name="total" class="form-control mr-1">in 
                                    <select class="form-control ml-1" name="currency" id="currency">
                                        <option value="1">USD</option>
                                        <option value="2">INR</option>
                                        <option value="3">EUR</option>
                                    </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Included Taxes</label>
                                    <select class="form-control" name="includes_taxes" id="includes_taxes">
                                        <option value="">Select</option>
                                        <option value="1">15%</option>
                                        <option value="1">0% Imports</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Employee</label>
                                    <select class="form-control" name="employee" id="employee">
                                        <option value="">Select</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label>Paid By</label><br>
                                <input type="radio" name="paid_by" style='position:relative;left:0;opacity:9'> Company
                                <input type="radio" name="paid_by" style='position:relative;left:0;opacity:9' checked> Employee (to reimburse)
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="date">Expense Date</label>
                                    <input class="form-control date" id="date" placeholder="Date" name="date" id="date" type="text">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Company</label>
                                    <select class="form-control" name="company" id="company">
                                        <option value="">Select</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Manager</label>
                                    <select class="form-control" name="manager" id="manager">
                                        <option value="">Select</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Account</label>
                                    <select class="form-control" name="account" id="account">
                                        <option value="">Select</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Analytic Distribution</label>
                                    <select class="form-control" name="analytic_distribution" id="analytic_distribution">
                                        <option value="">Select</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-9">
                                <label>Note</label>
                                <input type="textarea" name="note" class="form-control">
                            </div>
                        </div>
                        <div class="form-actions box-footer">
                            <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                <?php echo $this->lang->line('xin_save'); ?> </button>
                        </div>
                        <!-- <?php echo form_close(); ?> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php } ?>
<div class="box <?php echo $get_animate; ?>">
    <div class="box-header with-border">
        <h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
            Employee Expenses </h3>
    </div>
    <div class="box-body">
        <div class="box-datatable ">
            <table class="datatables-demo table table-striped table-bordered" id="invoice_table">
                <div class="row d-flex justify-content-end">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Description</th>
                            <th>Expense Date</th>
                            <th>Category</th>
                            <th>Paid By</th>
                            <th>Activities</th>
                            <th>Analytic Distribution</th>
                            <th>Company</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function(){
$('#invoice_table').dataTable({
                        "bDestroy": true,
                        });
    });
    
    </script>