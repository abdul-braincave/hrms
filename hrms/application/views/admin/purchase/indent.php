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
                    Indent</h3>
                <div class="box-tools pull-right"> <a class="text-dark collapsed" data-toggle="collapse" href="#add_form" aria-expanded="false">
                        <button type="button" class="btn btn-xs btn-primary"> <span class="ion ion-md-add"></span>
                            <?php echo $this->lang->line('xin_add_new'); ?></button>
                    </a>
                </div>
            </div>
            <div id="add_form" class="collapse add-form <?php echo $get_animate; ?>" data-parent="#accordion" style="">
                <div class="box-body">
                    <?php $attributes = array('name' => 'purchase_order', 'id' => 'xin-form', 'autocomplete' => 'off'); ?>
                    <?php $hidden = array('user_id' => $session['user_id']); ?>
                    <?php echo form_open_multipart('admin/purchase/p_order_add', $attributes, $hidden);
                    ?>
                    <div class="form-body">
                        <!-- <div class="row">
                            <div class="col-md-4">
                                <label>Add New Purchase Order from</label>
                                <select class="form-control" id="type" name="type" onchange="getAddType()">
                                    <option value="">Select</option>
                                    <option value="pr">By Purchase Requistion Number</option>
                                    <option value="new">Manual Entry</option>
                                </select>
                            </div>
                        </div> -->
                        <!-- <div id="pr_div">
                            <div class="row">
                                <div class="col-md-4">
                                    <label>Select Purchase Requistion Number</label>
                                    <?php $pr = $this->db->get('purchase_requistion')->result(); ?>
                             
                                    <select name="preq_id" id="pr_id" class="form-control" data-plugin="select_hrm" data-placeholder="Select Purchase Requistion Number" onchange="getDetails()">
                                        <option value="">Select</option>
                                        <?php foreach ($pr as $val) { ?>
                                            <option value="<?php echo $val->purchase_requistion_id ?>"><?php echo $val->porder_id ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Project Name</th>
                                                <th>Employee Name</th>
                                                <th>Purchase Requistion Number</th>
                                                <th>Status</th>
                                            </tr>

                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><label id="p_name"></label></td>
                                                <td><label id="e_name"></label></td>
                                                <td><label id="pr_no"></label></td>
                                                <td><label id="status"></label></td>
                                            </tr>
                                        </tbody>
                                    </table>

                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-striped table-responsive">
                                        <thead>
                                            <tr>
                                                <th>Sl</th>
                                                <th>Item</th>
                                                <th>Supplier</th>
                                                <th>Price</th>
                                                <th>Description</th>
                                                <th>Quantity</th>
                                                <th>Remark</th>
                                            </tr>
                                        </thead>
                                        <tbody class="AddItem2" id="conf_pr_data">

                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th style="border: none !important;">
                                                    <a href="javascript:void(0)" class="btn-sm btn-success" id="addButton2">Add</a>
                                                </th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div> -->
                        <div id="add_new">
                            <input type="hidden" name="type" value="new">
                            <div class="row">
                                <div class="col-md-3">
                                    <label>Employee</label>
                                    <select class="form-control" id="customer" name="name_customer" class="form-control" data-plugin="select_hrm" data-placeholder="Select Employee">
                                        <option>Select</option>
                                        <?php foreach ($all_customers as $users) { ?>
                                            <option value="<?php echo $users->user_id ?>"><?php echo $users->first_name . " " . $users->last_name; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label>Project Name</label>
                                    <select class="form-control" id="project" name="name_project" class="form-control" data-plugin="select_hrm" data-placeholder="Select Project">
                                        <option>Select</option>
                                        <?php foreach ($all_projects as $project) { ?>
                                            <option value="<?php echo $project->project_id ?>"><?php echo $project->project_title ?></option>
                                        <?php } ?>
                                    </select>
                                </div>

                                <!-- <div class="col-md-4">
                                <label>Required Date</label>
                                <input type="text" class="form-control date" name="req_date">
                            </div> -->
                                <div class="col-md-3">
                                    <label>Supplier Name</label>
                                    <select class="form-control" id="sup" name="name_supplier" class="form-control" data-plugin="select_hrm" data-placeholder="Select Supplier" onchange="getProductbySup(this.value)">
                                        <option>Select</option>
                                        <?php foreach ($all_suppliers as $suppliers) { ?>
                                            <option value="<?php echo $suppliers->supplier_id ?>"><?php echo $suppliers->supplier_name ?></option>
                                        <?php } ?>
                                    </select>

                                </div>
                                <div class="col-md-3">
                                    <label>Project Site Address</label>
                                    <textarea class="form-control" rows="5" cols="80" name="s_add"></textarea>

                                </div>

                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <label>GST</label>
                                    <select class="form-control" id="order_gst2" name="order_gst2">
                                        <option>Select</option>
                                        <?php $all_gst = $this->db->get('xin_gst')->result();
                                        foreach ($all_gst as $gst) { ?>
                                            <option value="<?php echo $gst->gst ?>"><?php echo $gst->gst ?></option>
                                        <?php } ?>
                                    </select>

                                </div>
                                <div class="col-md-3">
                                    <label>Discount</label>
                                    <input type="text" class="form-control" id="discount2" name="discount2">
                                </div>
                                <div class="col-md-3">
                                    <label>Supplier Refference</label>
                                    <input type="text" class="form-control" id="sup_ref23" name="sup_ref23">
                                </div>
                                <div class="col-md-3">
                                    <label>Payment Term</label>
                                    <select class="form-control" name="terms23">
                                        <option value="">Select</option>
                                         <?php $term=$this->db->get('xin_payment_term')->result(); foreach ($term as $terms) { ?>
                                        <option value="<?php echo $terms->payment_term ?>"><?php echo $terms->payment_term ?></option>
                                        <?php } ?>
                                    </select>
                                   
                                </div>
                            </div>
                            <div class="p-20">
                                <div class="table-responsive my-3 purchaseTable">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Sl</th>
                                                <th>Product</th>
                                                <th>Description</th>
                                                <th>Remark</th>
                                                <th>Price</th>
                                                <th>Quantity</th>
                                                <th>GT</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody class="AddItem" id="vendor_items_table1"></tbody>
                                        <tfoot>
                                            <tr>
                                                <th style="border: none !important;">
                                                    <a href="javascript:void(0)" class="btn-sm btn-success" id="addButton1">Add</a>
                                                </th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions box-footer" id="sub_btn">
                            <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                <?php echo $this->lang->line('xin_save'); ?> </button>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php } ?>
<div class="box <?php echo $get_animate; ?>">
    <div class="box-header with-border">
        <h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
            Indents </h3>
    </div>
    <div class="box-body">
        <div class="box-datatable table-responsive">
            <table class="datatables-demo table table-striped table-bordered" id="xin_table">
                <thead>
                    <tr>
                        <th><?php echo "Sl No."; ?></th>
                        <th><?php echo $this->lang->line('xin_action'); ?></th>
                        <th>Purchase Order No</th>
                        <th>Extracted Order From</th>
                        <th>Project Name</th>
                        <th>Employee</th>
                        <th>Status</th>
                        <th>Created Date</th>


                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).on('click', '#addButton2', function() {
        var number = $('.AddItem2 tr').length;
        var item = number + 1;
        // var supid = $('#sup').val();
        // getProductbySup(supid, item);
        $('.AddItem2').append(`
            <tr>
                <td style="min-width:130px">
                    <label>${item}</label>
                </td>
                <td>
                    <select class="form-control" name="u_item[]" id="u_item_${item}" data-plugin="select_hrm" data-placeholder="Select Product" onclick="getProductDetail(this.value, ${item})">
                        <?php foreach ($all_products as $product) { ?>
                            <option value="<?php echo $product->product_id ?>"><?php echo $product->product_name ?></option>
                        <?php } ?>
                    </select>
                </td>
                <td>
                                    <select class="form-control"  name="u_supplier[]" id="u_supplier_${item}" data-plugin="select_hrm" data-placeholder="Select Supplier" onclick="getProductQtn(this.value,'${item}')">                    
                                    </select>                              
                                </td>
                                <td>
                                    <input type="text" name="u_price[]" id="u_price_${item}"  class="form-control">
                                </td>
                                <td>
                                    <textarea class="form-control" name="u_description[]" id="u_description_${item}"></textarea>
                                </td>
                                <td>
                                    <input class="form-control" type="text" name="u_qty[]" id="u_qty_${item}">
                                </td>
                                <td>
                                    <input class="form-control" type="text" name="u_remark[]" id="u_remark_${item}">
                                </td>
                <td>
                    <button type="button" name="clear" class="btn btn-danger remove-input-field"><i class="ti-trash"></i></button>
                </td>
            </tr>
        `);
    });
</script>

<script>
    $(document).on('click', '#addButton1', function() {
        var number = $('.AddItem tr').length;
        var item = number + 1;
        var supid = $('#sup').val();
        getProductbySup(supid, item);
        $('.AddItem').append(`
            <tr>
                <td style="min-width:130px">
                    <label>${item}</label>
                </td>
                <td>
                    <select class="form-control" name="product_id[]" id="product_${item}" onclick="getProductQtn2(this.value, ${item})">
                    </select>
                </td>
                <td>
                    <textarea class="form-control" name="u_description[]" id="u_2description_${item}"></textarea>
                </td>
                <td>
                    <input class="form-control" type="text" name="u_remark[]" id="u_remark_${item}">
                </td>
                <td>
                    <input type="text" name="u_price2[]" id="u_2price_${item}" class="form-control">
                </td>
                <td>
                    <input class="form-control" type="text"  name="u_qty[]" id="u_2qty_${item}" oninput="getTotal(this.value, ${item})">
                </td>
                <td>
                    <input class="form-control" type="text"  name="u_gt[]" id="u_gt_${item}" readonly>
                </td>
                <td>
                    <button type="button" name="clear" class="btn btn-danger remove-input-field"><i class="ti-trash"></i></button>
                </td>
            </tr>
        `);
    });

    function getProductbySup(supid, num) {
        // var number = $('.AddItem tr').length;
        // var item = number + 1;
        $.ajax({
            type: "POST",
            url: "<?php echo base_url() . 'admin/purchase/get_sup_product/'; ?>" + supid,
            data: {
                supplier_id: supid
            },
            success: function(data) {
                var product_data = jQuery.parseJSON(data);
                // console.log(data);
                var targetSelect = $("#product_" + num);
                // $('#u_2description_'+num).val(product_data[0].description);

                targetSelect.empty();

                for (var i = 0; i < product_data.length; i++) {
                    targetSelect.append(`<option value="${product_data[i].product_id}">${product_data[i].product_name}</option>`);
                }
            },
            error: function() {
                toastr.error("Supplier Not Found");
            }
        });
    }
</script>

<script>
    function getTotal(id, number) {
        // debugger;
        var qtnty = parseInt($('#u_2qty_' + number).val());
        var price = parseInt($('#u_2price_' + number).val());
        var gt = 0;

        gt = qtnty * price;
        // console.log(id);
        // console.log(price);
        // console.log(gt);

        $('#u_gt_' + number).val(gt);
    }

    // function getProductQtn2(id, number) {
    //     var supplier_id = $('#sup').val();
    //     console.log(supplier_id);

    //     $.ajax({
    //         type: "POST",
    //         url: "<?php //echo base_url() . 'admin/purchase/get_product_qtn/'; 
                        ?>" + supplier_id + "/" + id,
    //         data: JSON,
    //         success: function(data) {
    //             var product_data = jQuery.parseJSON(data);
    //             console.log(data);
    //             $("#u_price_" + number).val(product_data[0].supplier_item_price);
    //         },
    //         error: function() {
    //             toastr.error("Price Not Found");
    //         }
    //     });
    // }
    function getProductQtn2(id, number) {
        var supplier_id = $('#sup').val();
        console.log(supplier_id);

        $.ajax({
            type: "POST",
            url: "<?php echo base_url() . 'admin/purchase/get_product_qtn/'; ?>" + supplier_id + "/" + id,
            data: JSON,
            success: function(data) {
                var product_data = jQuery.parseJSON(data);
                console.log(product_data.prd_des);
                $('#u_2description_' + number).val(product_data[0].supplier_item_description);

                $("#u_2price_" + number).val(product_data[0].supplier_item_price);
            },
            error: function() {
                toastr.error("Price Not Found");
            }
        });
    }

    // function getProductbySup(supid) {

    //     $.ajax({
    //         type: "POST",
    //         url: "<?php echo base_url() . 'admin/purchase/get_sup_product/'; ?>" + supid,
    //         data: { supplier_id: supid }, // Include selected supplier ID in the request
    //         success: function(data) {
    //             var product_data = jQuery.parseJSON(data);
    //             console.log(data);
    //             var targetSelect = $(".pdrct");

    //             // Clear existing options
    //             targetSelect.empty();

    //             // Populate options based on the result
    //             for (var i = 0; i < product_data.length; i++) {
    //                 targetSelect.append('<option value="' + product_data[i].product_id + '">' + product_data[i].product_name + '</option>');
    //             }
    //         },
    //         error: function() {
    //             toastr.error("Supplier Not Found");
    //         }
    //     });
    // }
    // function getProductDetail(id,number){
    //         // var id=$("#u_item_"+number+" option:selected").val();
    //         $.ajax({
    //                     type:"POST",
    //                     url:"<?php //echo base_url().'admin/purchase/get_product_detail/';
                                ?>"+id, 
    //                     data: JSON,
    //                     success:function(data){
    //                         var product_data = jQuery.parseJSON(data);
    //                       //  $("#u_supplier_"+number).val(product_data[0].supplier_name);
    //                        var targetSelect = $("#u_supplier_"+number);

    //                         // Clear existing options
    //                         targetSelect.empty();

    //                         // Populate options based on the result
    //                         for (var i = 0; i < product_data.length; i++) {
    //                             targetSelect.append('<option value="' + product_data[i].supplier_id + '">' + product_data[i].supplier_name + '</option>');
    //                         }      
    //                     },
    //                     error:function(){
    //                         toastr.error("Supplier Not Found");
    //                     }
    //                 });
    //     }


    $(document).on('click', '.remove-input-field', function() {
        $(this).parents('tr').remove();


    });
</script>

<script type="text/javascript">
    $(document).ready(function() {
        // $('#pr_div').hide();
        // $('#add_new').hide();
        // $('#sub_btn').hide();

        $('#add_new').show();

    });

    // function getAddType() {
    //     var val = $('#type').val();
    //     // console.log(val);
    //     if (val == "pr") {
    //         $('#pr_div').show();
    //         $('#add_new').hide();
    //         $('#sub_btn').show();

    //     }

    //     if (val == "new") {
    //         $('#add_new').show();
    //         $('#pr_div').hide();
    //         $('#sub_btn').show();

    //     }
    // }
    function getPrdDet(id, number) {
        //var supplier_id=$('#sup').val();
        // console.log(supplier_id);

        $.ajax({
            type: "POST",
            url: "<?php echo base_url() . 'admin/purchase/get_product_details/'; ?>" + id,
            data: JSON,
            success: function(data) {
                var product_data = jQuery.parseJSON(data);
                console.log(data);
                $("#description" + number).text(product_data[0].description);
            },
            error: function() {
                toastr.error("Description Not Found");
            }
        });
    }

    function getDetails() {
        // debugger
        var pr_id = $('#pr_id').val();
        // console.log(pr_id);
        $.ajax({
            type: "POST",
            url: "<?php echo base_url() . 'admin/purchase/getPRDetails/'; ?>" + pr_id,
            data: JSON,
            success: function(data) {
                var product_data = jQuery.parseJSON(data);
                console.log(data);
                $("#p_name").text(product_data.pr_detail[0].project_title);
                $("#e_name").text(product_data.pr_detail[0].first_name + " " + product_data.pr_detail[0].last_name);
                $("#pr_no").text(product_data.pr_detail[0].porder_id);
                $("#status").text(product_data.pr_detail[0].status);


                let abc = product_data.con_pr_data.map((r, index) => {
                    var confItemId = `${r.conf_item_id}`;
                    console.log(confItemId);


                    return (`
                            <tr>
                                <td>${index+1}</td>
                                <td>
                                    <select class="packing_dropdown form-control" name="u_item[]" id="u_item_${index}" onclick="getProductDetail(this.value,'${index}');">
                                        <option value="">Select product</option>
                                        ${
                                            product_data.all_products.map((product) => 
                                                `<option value="${product.product_id}" ${product.product_id == confItemId ? 'selected' : ''}>${product.product_name}</option>`
                                            ).join('')
                                        }
                                    </select>
                                </td>
                                <td>
                                    <select class="packing_dropdown form-control select22" name="u_supplier[]" id="u_supplier_${index}" onclick="getProductQtn(this.value,'${index}')">                    
                                    </select>                              
                                </td>
                                <td>
                                    <input type="text" name="u_price[]" id="u_price_${index}" value="${r.conf_price}" class="form-control">
                                </td>
                                <td>
                                    <textarea class="form-control" name="u_description[]" id="u_description_${index}">${r.conf_desc}</textarea>
                                </td>
                                <td>
                                    <input class="form-control" type="text" value="${r.conf_qty}" name="u_qty[]" id="u_qty_${index}">
                                </td>
                                <td>
                                    <input class="form-control" type="text" value="${r.conf_remark}" name="u_remark[]" id="u_remark_${index}">
                                </td>
                            </tr>
                        `);

                });

                $('#conf_pr_data').html(abc.join(''));

            },
            error: function() {
                toastr.error("Price Not Found");
            }
        });
    }

    function getProductQtn(id, number) {
        var iid2 = $('#u_item_' + number).val();
        console.log(id, number)
        $.ajax({
            type: "POST",
            url: "<?php echo base_url() . 'admin/purchase/get_product_qtn/'; ?>" + id + "/" + iid2,
            data: JSON,
            success: function(data) {
                console.log(data)
                var product_data = jQuery.parseJSON(data);

                $("#u_price_" + number).val(product_data[0].supplier_item_price);
            },
            error: function() {
                toastr.error("Price Not Found");
            }
        });
    }


    function getProductDetail(id, number) {
        // var id=$("#u_item_"+number+" option:selected").val();

        $.ajax({
            type: "POST",
            url: "<?php echo base_url() . 'admin/purchase/get_product_detail/'; ?>" + id,
            data: JSON,
            success: function(data) {
                var product_data = jQuery.parseJSON(data);
                //  $("#u_supplier_"+number).val(product_data[0].supplier_name);
                var targetSelect = $("#u_supplier_" + number);
                $('#u_description_' + number).val(product_data[0].description);

                // Clear existing options
                targetSelect.empty();

                // Populate options based on the result
                for (var i = 0; i < product_data.length; i++) {
                    targetSelect.append('<option value="' + product_data[i].supplier_id + '">' + product_data[i].supplier_name + '</option>');
                }
            },
            error: function() {
                toastr.error("Supplier Not Found");
            }
        });
    }
</script>