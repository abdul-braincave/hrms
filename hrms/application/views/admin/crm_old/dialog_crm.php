<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if(isset($_GET['jd']) && isset($_GET['crm_id']) && $_GET['data']=='crm'){

?>

<?php $session = $this->session->userdata('username');?>
<?php $user_info = $this->Xin_model->read_user_info($session['user_id']);?>

<div class="modal-header">
    <?php echo form_button(array('aria-label' => 'Close', 'data-dismiss' => 'modal', 'type' => 'button', 'class' => 'close', 'content' => '<span aria-hidden="true">×</span>')); ?>
    <h4 class="modal-title" id="edit-modal-data"><?php echo "Edit Individual Customer Data";?></h4>
</div>
<?php $attributes = array('name' => 'edit_crm', 'id' => 'edit_crm', 'autocomplete' => 'off', 'class'=>'m-b-1');?>
<?php $hidden = array('_method' => 'EDIT', '_token' => $crm_id, 'ext_name' => $crm_id);?>
<?php echo form_open('admin/crm/update/'.$crm_id, $attributes, $hidden);?>
<div class="modal-body">
<div class="row">
                    <input type="hidden" name="crm_id" value="<?php echo $crm_id; ?>">
                            <div class="col-md-12">                                                                                               
                            <div class="row">                                    
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Customer Name<i class="hrsale-asterisk">*</i></label>
                                            <input type="text" name="cust_name" id="cust_name" class="form-control"
                                            placeholder="Customer Name" value="<?php echo $customer_name;?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Contact Number<i class="hrsale-asterisk">*</i></label>
                                            <input type="number" name="cust_number" id="cust_number" class="form-control"
                                            placeholder="Contact Number" value="<?php echo $contact_number;?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Email</label>
                                            <input type="email" name="custmr_email" id="custmr_email" class="form-control"
                                            placeholder="Customer Email" value="<?php echo $email;?>">
                                        </div>
                                    </div>
                                </div> 
                                <div class="row">                                    
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Postal Code<i class="hrsale-asterisk">*</i></label>
                                            <input type="number" name="po_code" id="po_code" class="form-control"
                                            placeholder="Postal Code" value="<?php echo $postal_code;?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Address</label>
                                            <textarea name="indv_addres" id="indv_addres" class="form-control"><?php echo $cust_address;?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Unit Number<i class="hrsale-asterisk">*</i></label>
                                            <input type="text" name="u_num" id="u_num" class="form-control"
                                            placeholder="Unit Number" value="<?php echo $unit_number;?>">
                                        </div>
                                    </div>
                                </div> 
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Credit Limit</label>
                                            <input type="number" name="c_limit" id="c_limit" class="form-control"
                                            placeholder="Credit Limit" value="<?php echo $credit_limit;?>">
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                           
                        </div>
                       
   
   
</div>
<!--</div>-->
<div class="modal-footer">
    <?php echo form_button(array('data-dismiss' => 'modal', 'type' => 'button', 'class' => 'btn btn-secondary', 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_close'))); ?>
    <?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_update'))); ?>
</div>
<?php echo form_close(); ?>
<script type="text/javascript">
$(document).ready(function() {
$("#edit_crm").submit(function(e) {

e.preventDefault();
var obj = $(this),
    action = obj.attr('name');
$('.save').prop('disabled', true);
$('.icon-spinner3').show();
$.ajax({
    type: "POST",
    url: base_url + "/update",
    data: obj.serialize() + "&is_ajax=1&edit_type=edit_crm&form=" + action,
    cache: false,
    success: function(JSON) {
        if (JSON.error != '') {
            toastr.error(JSON.error);
            $('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
            $('.save').prop('disabled', false);
            $('.icon-spinner3').hide();
        } else {

            var table_individual = $('#table_individual').dataTable({
                        "bDestroy": true,
                        "ajax": {
                            url: "<?php echo site_url("admin/crm/crmlist") ?>",
                            type: 'GET'
                        },
                       /* dom: 'lBfrtip',
                        "buttons": ['csv', 'excel', 'pdf',
                        'print'], */ // colvis > if needed
                        "fnDrawCallback": function(settings) {
                            $('[data-toggle="tooltip"]').tooltip();
                        }
                    });
                    table_individual.api().ajax.reload(function() {
                        toastr.success(JSON.result);
                    }, true);
                    $('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
                    $('.icon-spinner3').hide();
                    $('.edit-modal-data').modal('toggle');
                    $('.save').prop('disabled', false);

        }
    }
});
});
});
</script>

<?php }?>