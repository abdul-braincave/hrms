<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if(isset($_GET['jd']) && isset($_GET['crm_id']) && $_GET['data']=='crm'){

?>

<?php $session = $this->session->userdata('username');?>
<?php $user_info = $this->Xin_model->read_user_info($session['user_id']);?>

<div class="modal-header">
    <?php echo form_button(array('aria-label' => 'Close', 'data-dismiss' => 'modal', 'type' => 'button', 'class' => 'close', 'content' => '<span aria-hidden="true">×</span>')); ?>
    <h4 class="modal-title" id="edit-Individual-modal-data"><?php echo "Edit Individual Quotation Data";?></h4>
</div>
<?php $attributes = array('name' => 'edit_indv_quote_crm', 'id' => 'edit_indv_quote_crm', 'autocomplete' => 'off', 'class'=>'m-b-1');?>
<?php $hidden = array('_method' => 'EDIT', '_token' => $crm_q_id, 'ext_name' => $crm_q_id);?>
<?php echo form_open('admin/crm/indv_quote_update/'.$crm_q_id, $attributes, $hidden);?>
<div class="modal-body">
<div class="row">
                    <input type="hidden" name="crm_q_id" value="<?php echo $crm_q_id; ?>">
                    <input type="hidden" name="quote_for" id="userid" value="<?php echo $quote_for; ?>">
                            <div class="col-md-12">                                                                                               
                            <div class="row">   
                                    <div class="col-md-3">
                                    <div class="form-group">

                                    <label for="quotation_amount">Quotation Subject Title <i class="hrsale-asterisk">*</i></label>
                                        <input type="text" name="q_title" id="q_title" class="form-control"
                                            placeholder="Quotation Subject Title">
                                    </div>                                 
                                    </div>                                 
                                    <div class="col-md-3">
                                        <div class="form-group">
                                        <label>Project Title<i class="hrsale-asterisk">*</i></label>
                                        <input type="text" name="indv_proj_id" id="indv_proj_id" value="<?php echo $indv_proj_id; ?>" class="form-control">
                                           
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>ATTN<i class="hrsale-asterisk">*</i></label>
                                            <input type="text" name="indv_quote_attn" id="indv_quote_attn" class="form-control"
                                            placeholder="Contact Number" value="<?php echo $indv_quote_attn;?>">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Quotation Amount</label>
                                            <input type="text" name="quote_amnt" id="quote_amnt" class="form-control"
                                            placeholder="Customer Email" value="<?php echo $quote_amnt;?>">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Letter of Acceptance No<i class="hrsale-asterisk">*</i></label>
                                            <input type="text" name="quote_letter" id="quote_letter" class="form-control"
                                            placeholder="Project Description" value="<?php echo $quote_letter;?>">
                                        </div>
                                    </div> 
                                </div> 
    
                            </div> 
                            <div class="row pt-4">
                            <div class="col-md-4">
                                <label>Quotation Terms & Condition</label>
                                <select name="term_condition_id" id="term_condition_id" class="form-control">
                                <option>Select Term Condition</option>
                                <?php foreach($get_term_condition as $term_condition){ ?>
                                <option <?php echo ($term_condition->term_id == $term_condition_id)? "selected" : " "; ?> value="<?php echo $term_condition->term_id; ?>"><?php echo $term_condition->term_title; ?></option>
                                            <?php } ?>
                                        </select>
                                </div>
                            
                            <div class="col-md-4">
                                <label> </label>
                                <textarea class="form-control" placeholder="Quotation Terms &amp; Condition" name="terms_condition" id="terms_condition"><?php echo $terms_condition; ?></textarea>
                            </div>
                            </div>  
                            <br>
                            <div class="form-group">

                                <a href="javascript:void(0)" class="btn-sm btn-success task">Add New Task</a>

                            </div>
                            <div id="task_div">
                            <div style="margin-top:10px;"><div class="row">
                                <?php $i=1; foreach($get_all_task as $tasks){ ?>
                                    <div class="col-md-12">

                                        <div class="form-group">
                                            <div class="row">

                                                <div class="col-md-12">
                                                   <label>Task <?php echo $i; ?></label>
                                                    <input type="text" name="task_name[]" class="form-control"
                                                        placeholder="Task Name" value="<?php echo $tasks->task; ?>">
                                                </div>

                                            </div>
                                        </div>


                                    </div>

                                    <div class="col-md-12">

                                        <ul class="nav nav-tabs" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" data-toggle="tab" href="#tabs-1-<?php echo $i;?>"
                                                    role="tab">Task Description</a>
                                            </li>
                                           
                                            <li class="nav-item">
                                                <a class="nav-link" data-toggle="tab" href="#tabs-2-<?php echo $i;?>" role="tab">Sub Tasks</a>
                                            </li>
                                        </ul><!-- Tab panes -->
                                        <div class="tab-content"
                                            style="border: 1px solid; border-top: none; border-color: #dee2e6;">
                                            <div class="tab-pane active" id="tabs-1-<?php echo $i;?>" role="tabpanel">
                                                <div class="container-fluid">
                                                <textarea name="task_description[]" id="task_description<?php echo $i;?>" placeholder="Detail" style="width:250px"><?php echo $tasks->task_description; ?></textarea>
                                                </div>

                                            </div>
                                           
                                            <div class="tab-pane" id="tabs-2-<?php echo $i;?>" role="tabpanel">
                                                <div class="container-fluid">
                                                    <table class="table">
                                                        <thead>
                                                            <tr>
                                                                <th>Item</th>
                                                                <th>Description</th>
                                                                <th>Detail</th>
                                                                <th>Unit</th>
                                                                <th>Price</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="AddItem" id="vendor_items_table<?php echo $i;?>">
                                                        <?php $j=1;foreach($get_all_subtasks as $subtasks){ ?>
                                                            <!-- <input type="hidden" name="sub_task_id" value="<?php //echo $subtasks->sub_task_id?>"> -->
                                                        <tr>
                                                        <td style="min-width:100px">
                                                                <label><?php echo $j;?><label>
                                                            </td>
                                                            <td style="min-width:250px">
                                                                <textarea name="description[]" id="description<?php echo $j;?>" placeholder="Description" style="width:250px" ><?php echo $subtasks->description; ?></textarea>
                                                            </td>
                                                            <td style="min-width:100px">
                                                            <textarea name="detail[]" id="detail<?php echo $j;?>" placeholder="Detail" style="width:250px" ><?php echo $subtasks->detail; ?></textarea>
                                                            </td>
                                                            <td style="min-width:100px">
                                                                <select class="packing_dropdown form-control select22" name="unit_id[]">
                                                                <option value="">Select Unit</option>
                                                                <?php foreach($all_units as $unit){?>
                                                                    <option value="<?php echo $unit->unit_id;?>"<?php echo (($subtasks->unit_id == $unit->unit_id)?'selected':''); ?>><?php echo $unit->unit;?></option>
                                                                    <?php } ?>
                                                                
                                                                </select>
                                                            </td>
                                                            
                                                            <td style="min-width:100px">
                                                                <input type="text" name="unit_rate[]" id="unit_rate<?php echo $j;?>"  placeholder="Unit Rate" class="form-control calculate" value="<?php echo $subtasks->unit_rate; ?>" >
                                                            </td>
                                                        
                                                            <td>
                                                                <button type="button" name="clear" id="clear" class="btn btn-danger remove-input-field"><i class="ti-trash"></i></button>
                                                            </td>
                                                        </tr>
                                                        <?php $j++; } ?>
                                                    </tbody>
                                                        <tfoot>
                                                            <tr>
                                                                <th style="border: none !important;">
                                                                    <a href="javascript:void(0)"
                                                                        class="btn-sm btn-success addButton1" onclick="sub_tasks('<?php echo $i;?>')">Add</a>
                                                                </th>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                </div></div>
                                <?php $i++;  } ?>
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
    $(document).on('change',"#term_condition_id",function(){
        var id=$(this).val();
        $.ajax({
            type:'GET',
            url: base_url + "/get_term_details/" + id,
            data: JSON,

            success: function(JSON) {
                 var data= jQuery.parseJSON(JSON);
               $("#terms_conditions").val(data[0].term_description)
            },
            error: function() {
                toastr.error("Something went wrong");
            }

        });
    });


    

$("#edit_indv_quote_crm").submit(function(e) {
e.preventDefault();
var obj = $(this),
    action = obj.attr('name');
$('.save').prop('disabled', true);
$('.icon-spinner3').show();
$.ajax({
    type: "POST",
    url: base_url + "/indv_quote_update",
    data: obj.serialize() + "&is_ajax=1&edit_type=edit_indv_quote_crm&form=" + action,
    cache: false,
    success: function(JSON) {
        if (JSON.error != '') {
            toastr.error(JSON.error);
            $('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
            $('.save').prop('disabled', false);
            $('.icon-spinner3').hide();
        } else {
            var usrid = $('#userid').val();
            var crm_table_individual_quote = $('#crm_table_individual_quote').dataTable({
                
                "bDestroy": true,
                "ajax": {
                    url: base_url + '/crm_indv_quotation_list/' + usrid,
                    type: 'GET'
                },
                /*dom: 'lBfrtip',
                "buttons": ['csv', 'excel', 'pdf', 'print'], // colvis > if needed*/
                "fnDrawCallback": function(settings) {
                    $('[data-toggle="tooltip"]').tooltip();
                }
            });
            crm_table_individual_quote.api().ajax.reload(function() {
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


    var counter=<?php echo count($get_all_task); ?>;
   // $("#task_div").hide();
    var input = $('.timepicker_m').clockpicker({
        placement: 'bottom',
        align: 'left',
        autoclose: true,
        'default': 'now'
    });
    $(".task").on('click', function() {
        counter +=1;
        //$("#task_div").show();
        $("#task_div").append(`<div style="margin-top:10px;"><div class="row">
                                    <div class="col-md-12">

                                        <div class="form-group">
                                            <div class="row">

                                                <div class="col-md-12">
                                                   <label>Task`+counter+`</label>
                                                    <input type="text" name="task_name[]" class="form-control"
                                                        placeholder="Task Name">
                                                </div>

                                            </div>
                                        </div>


                                    </div>

                                    <div class="col-md-12">

                                        <ul class="nav nav-tabs" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" data-toggle="tab" href="#tabs-1-`+counter+`"
                                                    role="tab">Task Description</a>
                                            </li>
                                           
                                            <li class="nav-item">
                                                <a class="nav-link" data-toggle="tab" href="#tabs-2-`+counter+`" role="tab">Sub Tasks</a>
                                            </li>
                                        </ul><!-- Tab panes -->
                                        <div class="tab-content"
                                            style="border: 1px solid; border-top: none; border-color: #dee2e6;">
                                            <div class="tab-pane active" id="tabs-1-`+counter+`" role="tabpanel">
                                                <div class="container-fluid">
                                                <textarea name="task_description[]" id="task_description`+counter+`" placeholder="Detail" style="width:250px"></textarea>
                                                </div>

                                            </div>
                                           
                                            <div class="tab-pane" id="tabs-2-`+counter+`" role="tabpanel">
                                                <div class="container-fluid">
                                                    <table class="table">
                                                        <thead>
                                                            <tr>
                                                                <th>Item</th>
                                                                <th>Description</th>
                                                                <th>Detail</th>
                                                                <th>Unit</th>
                                                                <th>Price</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="AddItem" id="vendor_items_table`+counter+`"></tbody>
                                                        <tfoot>
                                                            <tr>
                                                                <th style="border: none !important;">
                                                                    <a href="javascript:void(0)"
                                                                        class="btn-sm btn-success addButton1" onclick="sub_tasks('`+counter+`')">Add</a>
                                                                </th>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                </div></div>`);
    });
    
   


$(document).on('click', '.remove-input-field', function() {
    $(this).parents('tr').remove();

    updateCalculationPQ();
});
function sub_tasks(id){
    var number = $('#vendor_items_table'+id+' tr').length;
        var item = number + 1;
        $('#vendor_items_table'+id).append(`
                    <tr>
                    <td style="min-width:100px">
                            <label>` + item + `<label>
                        </td>
                        <td style="min-width:250px">
                            <textarea name="description[]" id="description`+id+`" placeholder="Description" style="width:250px"></textarea>
                        </td>
                        <td style="min-width:100px">
                        <textarea name="detail[]" id="detail`+id+`" placeholder="Detail" style="width:250px"></textarea>
                        </td>
                        <td style="min-width:100px">
                             <select class="packing_dropdown form-control select22" name="unit_id[]">
                             <option value="">Select Unit</option>
                             <?php foreach($all_units as $unit){?>
                                <option value="<?php echo $unit->unit_id;?>"><?php echo $unit->unit;?></option>
                                <?php } ?>
                               
                            </select>
                        </td>
                        
                        <td style="min-width:100px">
                            <input type="text" name="unit_rate[]" id="unit_rate`+id+`"  placeholder="Unit Rate" class="form-control calculate ">
                        </td>
                       
                        <td>
                            <button type="button" name="clear" id="clear" class="btn btn-danger remove-input-field"><i class="ti-trash"></i></button>
                        </td>
                    </tr>
                `);
    }


});
</script>

<?php }?>