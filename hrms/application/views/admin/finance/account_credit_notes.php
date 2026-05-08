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
                    Credit Note</h3>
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
                                <label>Customer</label>
                                <input type="text" name="customer" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="invoice_date">Invoice Date</label>
                                    <input class="form-control date" id="invoice_date" placeholder="Invoice date" name="invoice_date" id="invoice_date" type="text">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="due_date">Due Date</label>
                                    <input class="form-control date" id="due_date" placeholder="Due date" name="due_date" id="due_date" type="text">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label>Delivery Address</label>
                                <input type="text" name="address" class="form-control">
                            </div>
                        </div>
                        <h3>Other Info</h3>
                        <h5>Invoice</h5>
                        <div class="row">
                            <div class="col-md-3">
                                <label>Customer Reference</label>
                                <input type="text" name="reference" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label>Salesperson</label>
                                <select class="form-control" name="salesperson" id="salesperson" onchange="getPODetails()">
                                    <option value="">Select</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>Recipient Bank</label>
                                <select class="form-control" name="Recipient" id="Recipient" onchange="getPODetails()">
                                    <option value="">Select</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>Payment Reference</label>
                                <input type="text" name="Reference" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="due_date">Delivery Date</label>
                                    <input class="form-control date" id="Delivery" placeholder="Delivery date" name="Delivery" id="due_date" type="text">
                                </div>
                            </div>
                        </div>
                        <h5>Accounting</h5>
                        <div class="row">
                            <div class="col-md-3">
                                <label>Company</label>
                                <select class="form-control" name="Company" id="Company" onchange="getPODetails()">
                                    <option value="">Select</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>Incoterm</label>
                                <select class="form-control" name="Incoterm" id="Incoterm" onchange="getPODetails()">
                                    <option value="">Select</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>Incoterm Location</label>
                                <input type="text" name="Location" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label>Fiscal Position</label>
                                <select class="form-control" name="Position" id="Position" onchange="getPODetails()">
                                    <option value="">Select</option>
                                </select>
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
                                <label>Auto Post</label>
                                <select class="form-control" name="Post" id="Post" onchange="getPODetails()">
                                    <option value="">Select</option>
                                    <option value="1">No</option>
                                    <option value="2">Yes</option>
                                </select>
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
            Credit Notes </h3>
    </div>
    <div class="box-body">
        <div class="box-datatable ">
            <table class="datatables-demo table table-striped table-bordered" id="invoice_table">
                <div class="row d-flex justify-content-end">
                    <thead>
                        <tr>
                            <th>Number</th>
                            <th>Customer</th>
                            <th>Invoice Date</th>
                            <th><?php echo $this->lang->line('xin_due_date'); ?></th>
                            <th>Tax Excluded</th>
                            <th>PEPPOL Status</th>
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