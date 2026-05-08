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
                    Vendor Payment</h3>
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
                                <label>Payment Type</label><br>
                                <input type="radio" name="payment_type" style='position:relative;left:0;opacity:9' checked> Send
                                <input type="radio" name="payment_type" style='position:relative;left:0;opacity:9'> Receive
                            </div>
                            <div class="col-md-3">
                                <label>Vendor</label>
                                <select class="form-control" name="Customer" id="Customer">
                                    <option value="">Select</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>Amount</label>
                                <input type="number" name="Amount" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="due_date">Date</label>
                                    <input class="form-control date" id="due_date" placeholder="Date" name="due_date" id="due_date" type="text">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label>Memo</label>
                                <input type="text" name="memo" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label>Journal</label>
                                <input type="text" name="Journal" class="form-control">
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
                                <label>Vendor Bank Account</label>
                                <select class="form-control" name="bank_account" id="bank_account">
                                    <option value="">Select</option>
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
            Vendor Payments </h3>
    </div>
    <div class="box-body">
        <div class="box-datatable ">
            <table class="datatables-demo table table-striped table-bordered" id="invoice_table">
                <div class="row d-flex justify-content-end">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Number</th>
                            <th>Journal</th>
                            <th>Payment Method</th>
                            <th>Vendor</th>
                            <th>Batch Payment</th>
                            <th>Amount in Currency</th>
                            <th>Amount</th>
                            <th>State</th>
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