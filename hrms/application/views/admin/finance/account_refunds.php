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
                    Refund</h3>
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
                            <div class="col-md-3">
                                <label>Vendor</label>
                                <select class="form-control" name="vendor" id="vendor">
                                    <option value="">Select</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>Bill Reference</label>
                                <input type="text" name="Reference" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label>Auto-Complete</label>
                                <select class="form-control" name="auto_complete" id="auto_complete">
                                    <option value="">Select</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="bill_date">Bill Date</label>
                                    <input class="form-control date" id="bill_date" placeholder="Bill date" name="bill_date" id="bill_date" type="text">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="accounting_date">Accounting Date</label>
                                    <input class="form-control date" id="accounting_date" placeholder="Accounting date" name="accounting_date" id="accounting_date" type="text">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label>Payment Reference</label>
                                <input type="text" name="payment_reference" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label>Recipient Bank</label>
                                <select class="form-control" name="recipient_bank" id="Recipient Bank">
                                    <option value="">Select</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="due_date">Due Date</label>
                                    <input class="form-control date" id="due_date" placeholder="Due date" name="due_date" id="due_date" type="text"> or
                                    <select class="form-control" name="payment_terms" id="payment_terms">
                                        <option value="">Payment Terms</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="journal">Journal</label>
                                    <select class="form-control" name="journal" id="journal">
                                        <option value="1">Purchases</option>
                                        <option value="2">Expense</option>
                                    </select> in 
                                    <select class="form-control" name="currency" id="currency">
                                        <option value="1">USD</option>
                                        <option value="2">INR</option>
                                        <option value="3">EUR</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <h3>Other Info</h3>
                        <h5>Accounting</h5>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Company</label>
                                    <select class="form-control" name="Company" id="Company">
                                        <option value="">Select</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Incoterm</label>
                                    <select class="form-control" name="Incoterm" id="Incoterm">
                                        <option value="">Select</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label>Incoterm Location</label>
                                <input type="text" name="incoterm_location" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Fiscal Position</label>
                                    <select class="form-control" name="fiscal_position" id="fiscal_position">
                                        <option value="">Select</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Intrastat Country</label>
                                    <select class="form-control" name="intrastat_country" id="intrastat_country">
                                        <option value="">Select</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Should Be Paid</label>
                                    <select class="form-control" name="should_be_paid" id="should_be_paid">
                                        <option value="1">No</option>
                                        <option value="2">Yes</option>
                                        <option value="3">Exception</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="payment_type"><?php echo $this->lang->line('xin_payment_type'); ?></label>
                                    <select class="form-control" placeholder="<?php echo $this->lang->line('xin_payment_type'); ?>" name="payment_type">
                                        <option value="">Select Payment Method</option>
                                        <?php foreach ($get_payment_methods as $methods) { ?>
                                            <option value="<?php echo $methods->method_name; ?>">
                                                <?php echo $methods->method_name; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Cash Rounding Method</label>
                                    <select class="form-control" name="cash_rounding" id="cash_rounding">
                                        <option value="">Select</option>
                                        <option value="1">Half Up</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Auto Post</label>
                                    <select class="form-control" name="auto_post" id="auto_post">
                                        <option value="1">No</option>
                                        <option value="2">At Date</option>
                                        <option value="3">Monthly</option>
                                        <option value="4">Quarterly</option>
                                        <option value="5">Yearly</option>
                                    </select>
                                </div>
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
            Refunds </h3>
    </div>
    <div class="box-body">
        <div class="box-datatable ">
            <table class="datatables-demo table table-striped table-bordered" id="invoice_table">
                <div class="row d-flex justify-content-end">
                    <thead>
                        <tr>
                            <th>Number</th>
                            <th>Vendor</th>
                            <th>Bill Date</th>
                            <th><?php echo $this->lang->line('xin_due_date'); ?></th>
                            <th>Reference</th>
                            <th>Tax Excluded</th>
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