<style>
    #add_form{
        height:100% !important;
    }
</style>
<input type="hidden" id="userid" value="<?php echo $crm_c_id;?>">
<div class="card">
  <div class="card-body">
    <h5 class="card-title">
        <div class="tabs">
            <span data-tab-value="#tab_1">Profile</span>
            <span data-tab-value="#tab_2">Project</span>
            <span data-tab-value="#tab_3">Quotations</span>
            <span data-tab-value="#tab_4">Invoice</span>
         
        </div>
    </h5>
    <!-- <h6 class="card-subtitle mb-2 text-muted">Card subtitle</h6> -->
    <p class="card-text"> 
        <div class="tab-content">
            <div class="tabs__tab active" id="tab_1" data-tab-info>
                <div class="box-header with-border">
                    <h3 class="box-title">Profile of <?php echo $company_name;?></h3>                        
                </div>
                <div class="box-body">
                        <div class="row">
                            <form method="post" action="<?php echo site_url('admin/crm/tabComUpdate')?>">
                                <input type="hidden" name="crm_c_id" value="<?php echo $crm_c_id; ?>">
                                <div class="col-md-12">                                                                                               
                                <div class="row">                                    
                                                               
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Company Name<i class="hrsale-asterisk">*</i></label>
                                            <input type="text" name="com_name" id="com_name" class="form-control"
                                            placeholder="Company Name" value="<?php echo $company_name;?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Name<i class="hrsale-asterisk">*</i></label>
                                            <input type="text" name="name" id="name" class="form-control"
                                            placeholder="Name" value="<?php echo $name;?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Company UEN</label>
                                            <input type="text" name="c_uen" id="c_uen" class="form-control"
                                            placeholder="Company UEN" value="<?php echo $company_uen;?>">
                                        </div>
                                    </div>
                                </div> 
                                <div class="row">                                    
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Contact Number<i class="hrsale-asterisk">*</i></label>
                                            <input type="number" name="c_number" id="c_number" class="form-control"
                                            placeholder="Contact Number" value="<?php echo $c_contact_number;?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Email</label>
                                            <input type="email" name="cust_email" id="cust_email" class="form-control"
                                            placeholder="Customer Email" value="<?php echo $c_email;?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Postal Code<i class="hrsale-asterisk">*</i></label>
                                            <input type="number" name="pos_code" id="pos_code" class="form-control"
                                            placeholder="Postal Code" value="<?php echo $c_postal_code;?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Address</label>
                                            <textarea name="com_address" id="com_address" class="form-control"><?php echo $address;?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Unit Number<i class="hrsale-asterisk">*</i></label>
                                            <input type="text" name="un_num" id="un_num" class="form-control"
                                            placeholder="Unit Number" value="<?php echo $c_unit_number;?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Credit Limit</label>
                                            <input type="number" name="cr_limit" id="cr_limit" class="form-control"
                                            placeholder="Credit Limit" value="<?php echo $c_credit_limit;?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                <label>Additinal Info</label>                           

                                            <div class="table-responsive my-3 purchaseTable">
                                                <table class="table">
                                                    <thead>
                                                        <tr>
                                                            <th>Sl No.</th>
                                                            <th>Person In Charge</th>
                                                            <th>Contact Number</th>
                                                            <th>Email</th>
                                                            <th>Address</th>                                                            
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="AddItem" id="vendor_items_table1"></tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <th style="border: none !important;">
                                                                <a href="javascript:void(0)" class="btn-sm btn-success"
                                                                    id="addButton1">+ Add New</a>
                                                            </th>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                          
                                           
                                </div>
                                    
                               
                                <input type="submit" class="btn btn-primary" value="Update">
                           </form>
                        </div>
                </div>
            </div>
            </div>

        <!--TAB 2 START-->

            <div class="tabs__tab" id="tab_2" data-tab-info>
                
                <div class="box-header with-border">
                    <h3 class="box-title">Project</h3>
                </div>
                <div class="box-body">
                    <?php $session = $this->session->userdata('username');?>
                 
                    <?php $get_animate = $this->Xin_model->get_content_animate();?>
                   
                    <?php $user_info = $this->Xin_model->read_user_info($session['user_id']);?>

                    <div class="box mb-4 <?php echo $get_animate;?>">
                        <div id="accordion">
                            <div class="box-header with-border">
                                <h3 class="box-title"><?php echo "Add New Project";?></h3>
                                <div class="box-tools pull-right"> <a class="text-dark collapsed" data-toggle="collapse" href="#crm-com-proj-form"
                                        aria-expanded="false">
                                        <button type="button" class="btn btn-xs btn-primary"> <span class="ion ion-md-add"></span>
                                        <?php echo "Add New Project";?></button>
                                    </a> </div>
                            </div>
                            <div id="crm-com-proj-form" class="collapse add-form <?php echo $get_animate;?>" data-parent="#accordion" style="">
                                <div class="box-body">
                                    <?php $attributes = array('name' => 'cm_crm_proj', 'id' => 'crm-proj-com-form', 'autocomplete' => 'off');?>
                                    <?php $hidden = array('_user' => $session['user_id']);?>
                                    <?php echo form_open('admin/crm/add_crm_com_proj', $attributes, $hidden);?>
                                    <div class="bg-white">
                                        <div class="box-block">
                                            <div class="row">
                                                <div class="col-md-12"> 
                                                    <input type="hidden" name="proj_for" value="<?php echo $crm_c_id?>">
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <label>Project Title</label>
                                                        <input type="text" class="form-control" name="proj_title" id="proj_title" placeholder="Project Title">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>Project Start Date</label>
                                                        <input type="date" class="form-control" name="proj_s_date" id="proj_s_date" placeholder="Project Start Date">
                                                    
                                                    </div>
                                                   
                                                    <div class="col-md-3">
                                                        <label>Project Deadline</label>
                                                        <input type="date" class="form-control" name="proj_stop" id="proj_stop" placeholder="Project Deadline">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>Project Desctiption</label>
                                                        <textarea class="form-control" name="proj_des" id="proj_des" placeholder="Project Desctiption"></textarea>
                                                    </div>                                                    
                                                </div>                                                                                                                         
                                                </div>                                   
                                                    
                                                    
                                                    
                                            
                                            </div>
                                        
                                        
                                            <div class="form-actions box-footer">
                                                <?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_save'))); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <?php echo form_close(); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <div class="box-body">
                    
                    <div class="box-datatable table-responsive">
                        <table class="datatables-demo table table-striped table-bordered" id="crm_table_com_proj" style="width:100%!important;">
                            <thead>
                                <tr>
                                    <th><?php echo $this->lang->line('xin_action');?></th>
                                    <th><?php echo "Project Title";?></th>                                             
                                    <th><?php echo "Project Start Date";?></th>                        
                                    <th><?php echo "Project Deadline";?></th>
                                    <th><?php echo "Project Desctiption";?></th>                                                                    
                                </tr>
                            </thead>
                        </table>
                    </div>
                    </div>


                   
                </div>
           
            </div>

        <!--TAB 2 END-->

        <!--TAB 3 START-->
            <div class="tabs__tab" id="tab_3" data-tab-info>
                
                <div class="box-header with-border">
                    <h3 class="box-title">Quotations</h3>
                </div>
                <div class="box mb-4 <?php echo $get_animate;?>">
                        <div id="accordion">
                            <div class="box-header with-border">
                                <h3 class="box-title"><?php echo "Add New Quotation";?></h3>
                                <div class="box-tools pull-right"> <a class="text-dark collapsed" data-toggle="collapse" href="#add_quot_form"
                                        aria-expanded="false">
                                        <button type="button" class="btn btn-xs btn-primary"> <span class="ion ion-md-add"></span>
                                        <?php echo "Add New Quotation";?></button>
                                    </a> </div>
                            </div>
                            <div id="add_quot_form" class="collapse add-form <?php echo $get_animate;?>" data-parent="#accordion" style="">
                                <div class="box-body">
                                    <?php $attributes = array('name' => 'crm_quote', 'id' => 'crm-com-quot-form', 'autocomplete' => 'off');?>
                                    <?php $hidden = array('_user' => $session['user_id']);?>
                                    <?php echo form_open('admin/crm/add_crm_quote', $attributes, $hidden);?>
                                    <div class="bg-white">
                                        <div class="box-block">
                                            <div class="row">
                                                <div class="col-md-12"> 
                                                    <input type="hidden" name="quote_for" value="<?php echo $crm_c_id?>">
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <label>Select Project</label>
                                                        <select class="form-control" name="proj" id="proj">
                                                            <option value="">Select</option>
                                                                <?php if(isset($get_all_proj)){foreach($get_all_proj as $proj){?>
                                                                    <option value="<?php echo $proj->crm_com_proj_id ;?>"><?php echo $proj->crm_com_proj_title;?></option>
                                                                <?php }}?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>ATTN</label>
                                                        <input type="text" class="form-control" name="attn" id="attn" placeholder="Attn">
                                                    
                                                    </div>
                                                   
                                                    <div class="col-md-3">
                                                        <label>Quotation Amount </label>
                                                        <input type="text" class="form-control" name="amnt" id="amnt" placeholder="Quotation Amount">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>Letter of Acceptance No</label>
                                                        <input type="text" class="form-control" name="letter" id="letter" placeholder="Letter of Acceptance No">
                                                    </div>                                                    
                                                </div>
                                                <div class="row pt-4">
                                                <div class="col-md-4">
                                                    <label>Quotation Terms & Condition</label>
                                                    <select name="term_condition_id" id="term_condition_id" class="form-control">
                                                    <option>Select Term Condition</option>
                                                    <?php foreach($get_term_condition as $term_condition){ ?>
                                                    <option value="<?php echo $term_condition->term_id; ?>"><?php echo $term_condition->term_title; ?></option>
                                                                <?php } ?>
                                                            </select>
                                                    </div>
                                                
                                                <div class="col-md-4">
                                                    <label> </label>
                                                    <textarea class="form-control" placeholder="Quotation Terms &amp; Condition" name="terms_condition" id="terms_condition"></textarea>
                                                </div>
                                                </div>                                                                                                                         
                                                </div>                                   
                                                    
                                                    
                                                    
                                            
                                            </div>
                                        
                                        
                                            <div class="form-actions box-footer">
                                                <?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_save'))); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <?php echo form_close(); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <div class="box-body">                    
                    <div class="box-datatable table-responsive">
                        <table class="datatables-demo table table-striped table-bordered" id="crm_table_com_quote" style="width:100%!important;">
                            <thead>
                                <tr>
                                    <th><?php echo "Sl No";?></th>                                             
                                    <th><?php echo $this->lang->line('xin_action');?></th>
                                    <th><?php echo "Quotation No";?></th>
                                    <th><?php echo "Project Name";?></th>                                             
                                    <th><?php echo "Name";?></th>                                             
                                    <th><?php echo "Email";?></th>                                             
                                    <th><?php echo "ATTN";?></th>                        
                                    <th><?php echo "Quotation Amount";?></th>
                                    <th><?php echo "Letter of Acceptance No";?></th>                                                                    
                                </tr>
                            </thead>
                        </table>
                    </div>
                    </div>
               
            </div>
        
        <!--TAB 3 END-->

        <!--TAB 4 START-->
        <div class="tabs__tab" id="tab_4" data-tab-info>
                
                <div class="box-header with-border">
                    <h4 class="box-title">Invoice</h4>
                </div>
                <div class="box-body">                    
                    <div class="box-datatable table-responsive">
                        <table class="datatables-demo table table-striped table-bordered" id="crm_table_com_invoice" style="width:100%!important;">
                            <thead>
                                <tr>
                                    <th><?php echo "Sl No.";?></th>                                             
                                    <th><?php echo $this->lang->line('xin_action');?></th>
                                    <th><?php echo "Project Name";?></th>                                             
                                    <th><?php echo "Name";?></th>                                             
                                    <th><?php echo "Created Date";?></th>                                             
                                                                                                       
                                </tr>
                            </thead>
                        </table>
                    </div>
                    </div>
               
            </div>
        
        <!--TAB 4 END-->


            
        </div>
    </p>

  </div>
</div>


    </div>





    <style>
        
 
        [data-tab-info] {
            display: none;
        }
 
        .active[data-tab-info] {
            display: block;
            
        }
 
        .tab-content {
            margin-top: 1rem;
            padding-left: 1rem;
            font-size: 14px;
            font-family: sans-serif;
            font-weight: bold;
            color: rgb(0, 0, 0);
        }
 
        .tabs {
            /* border-bottom: 1px solid grey; */
            background-color:  solid #d2d6de !important;
            font-size: 14px;
            color: rgb(0, 0, 0);
            display: flex;
            margin: 0;
        }
 
        .tabs span {
            background: #f8f9fa;
            padding: 10px;
            border: 1px solid rgb(255, 255, 255);
        }
 
        .tabs span:hover {
            background: rgb(55, 219, 46);
            cursor: pointer;
            color: black;
        }
    </style>


 <script type="text/javascript">

$(document).ready(function() {
    let number = $('.AddItem tr').length;
let item = number + 1;
    $.ajax({
    type: "POST",
    url: "<?php echo base_url().'admin/crm/get_comitems/';?>" + <?php echo $crm_c_id; ?>,
    success: function (data) {
        var product_data = jQuery.parseJSON(data);
        $("#pr_ic"+item).val(product_data.p_ic);
        $("#c_n"+item).val(product_data.c_n);
        $("#e_mail"+item).val(product_data.e_mail);
        $("#a_dd"+item).val(product_data.a_dd);
    },
    error: function () {
        toastr.error("Items Not Found");
    }
});

   

$('#addButton1').on('click', function() {
            var number = $('.AddItem tr').length;
            var item = number + 1;
            $('.AddItem').append(`
                    <tr>
                    <td style="min-width:130px">
                            <label>` + item + `<label>
                        </td>
                        <td style="min-width:200px">
                            <input type="text" placeholder="Person In Charge" name="pr_ic[]" id="pr_ic`+item+`" class="form-control">
                        </td>
                        <td style="min-width:200px">
                            <input type="text" placeholder="Contact Number" name="c_n[]" id="c_n`+item+`" class="form-control">
                        </td>
                        <td style="min-width:200px">
                            <input type="text" placeholder="Email" name="e_mail[]" id="e_mail`+item+`" class="form-control">
                        </td>
                        <td style="min-width:200px">
                            <textarea placeholder="Address" name="a_dd[]" id="a_dd`+item+`" class="form-control"></textarea>
                        </td>
                        
                        <td>
                            <button type="button" name="clear" id="clear" class="btn btn-danger remove-input-field"><i class="ti-trash"></i></button>
                        </td>
                    </tr>
                `);

        });


        $(document).on('click', '.remove-input-field', function() {
        $(this).parents('tr').remove();       
    });
    });


       
       // function to get each tab details
       const tabs = document.querySelectorAll('[data-tab-value]')
       const tabInfos = document.querySelectorAll('[data-tab-info]')

       tabs.forEach(tab => {
           tab.addEventListener('click', () => {
               const target = document
                   .querySelector(tab.dataset.tabValue);
               tabInfos.forEach(tabInfo => {
                   tabInfo.classList.remove('active')
               })
               target.classList.add('active');
           })
       })
       $("#term_condition_id").on('change',function(){
        var id=$(this).val();
        $.ajax({
            type:'GET',
            url: base_url + "/get_term_details/" + id,
            data: JSON,

            success: function(JSON) {
                 var data= jQuery.parseJSON(JSON);
               $("#terms_condition").val(data[0].term_description)
            },
            error: function() {
                toastr.error("Something went wrong");
            }

        });
    });
   </script>

