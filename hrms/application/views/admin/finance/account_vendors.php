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
                    Vendor</h3>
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
                                <div class="form-group">
                                    <label>Vendor Type</label><br>
                                    <input type="radio" name="customer_type" style='position:relative;left:0;opacity:9' checked> Person
                                    <input type="radio" name="customer_type" style='position:relative;left:0;opacity:9'> Company
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Profile Pic</label>
                                    <input type="file" name="pic" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Full Name</label>
                                    <input type="text" name="name" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" name="email" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Phone Number</label>
                                    <input type="text" name="phone" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Address</label>
                                    <input type="textarea" name="address" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Tax ID</label>
                                    <input type="text" name="tax_id" placeholder="Tax ID" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="company">Partner Level</label>
                                    <select class="form-control" placeholder="Partner Level" name="level">
                                        <option value="">Select Level</option>
                                        <option value="1">Gold</option>
                                        <option value="2">Silver</option>
                                        <option value="3">Bronze</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Website</label>
                                    <input type="text" name="Website" placeholder="Website" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="company">Language</label>
                                    <select class="form-control" placeholder="Language" name="Language">
                                        <option value="">Select Language</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="company">Tags</label>
                                    <select class="form-control" placeholder="Tags" name="Tags">
                                        <option value="">Select Tags</option>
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
            Vendors </h3>
    </div>
    <div class="box-body">
        <div class="box-datatable ">
            <table class="datatables-demo table table-striped table-bordered" id="invoice_table">
                <div class="row d-flex justify-content-end">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Activities</th>
                            <th>Country</th>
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