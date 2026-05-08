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
        height: 100% !important;
    }
</style>
<?php
/* Purchase view
*/
?>
<?php $session = $this->session->userdata('username'); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>
<?php $role_resources_ids = $this->Xin_model->user_role_resource(); ?>
<?php if (in_array('3102', $role_resources_ids)) { ?>

    <div class="box mb-4 <?php echo $get_animate; ?>">
        <div id="accordion">
            <div class="box-header with-border">
                <h3 class="box-title"><?php echo $this->lang->line('xin_add_new'); ?>
                    <?php echo $this->lang->line('xin_invoices_title'); ?></h3>
                <div class="box-tools pull-right"> <a class="text-dark collapsed" data-toggle="collapse" href="#add_form" aria-expanded="false">
                        <button type="button" class="btn btn-xs btn-primary"> <span class="ion ion-md-add"></span>
                            <?php echo $this->lang->line('xin_add_new'); ?></button>
                    </a> </div>
            </div>
            <div id="add_form" class="collapse add-form <?php echo $get_animate; ?>" data-parent="#accordion" style="">
                <div class="box-body">
                    <?php $attributes = array('name' => 'add_quotation', 'id' => 'xin-form', 'autocomplete' => 'off'); ?>
                    <?php $hidden = array('user_id' => $session['user_id']); ?>
                    <?php echo form_open_multipart('admin/finance/add_invoice', $attributes, $hidden); ?>
                    <div class="form-body">

                        <div class="row">
                            <div class="col-md-12">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <input type="hidden" name="" id="invoice_url" value="<?php echo base_url('admin/Finance/related_data') ?>">
                                        <input type="hidden" name="grandtotal" id="grand_total" />

                                        <label for="quotation_no"><?php echo "Quotation Number" ?>
                                            <i class="hrsale-asterisk">*</i>
                                        </label>
                                        <select class="form-control" name="quotation_no" id="quotation_no" data-plugin="xin_select" data-placeholder="<?php echo $this->lang->line('xin_customer'); ?>">
                                            <option value=""><?php echo $this->lang->line('xin_select_one'); ?></option>
                                            <?php foreach ($all_quotation as $estimate) { ?>
                                                <option value="<?php echo $estimate->bill_estimateid; ?>">
                                                    <?php echo $estimate->quotation_no; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="project_id"><?php echo $this->lang->line('xin_customer'); ?>
                                            <i class="hrsale-asterisk">*</i>
                                        </label>
                                        <select class="form-control" name="client_id" id="client_id" data-plugin="xin_select" data-placeholder="<?php echo $this->lang->line('xin_customer'); ?>">
                                            <option value=""><?php echo $this->lang->line('xin_select_one'); ?></option>
                                            <?php foreach ($all_customer as $crm) { ?>
                                                <option value="<?php echo $crm->client_id; ?>">
                                                    <?php echo ($crm->f_name) ?? $crm->client_company_name; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="project_id"><?php echo $this->lang->line('xin_project'); ?>
                                            <i class="hrsale-asterisk">*</i>
                                        </label>
                                        <select class="form-control" name="project_id" id="project_id" data-plugin="xin_select" data-placeholder="<?php echo $this->lang->line('xin_customer'); ?>">
                                            <option value=""><?php echo $this->lang->line('xin_select_one'); ?></option>
                                            <?php foreach ($get_all_projects as $project) { ?>
                                                <option value="<?php echo $project->project_id; ?>">
                                                    <?php echo $project->project_title; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>DO Number</label>
                                                <input  type="text" name="m_do_no" class="form-control">
                                            </div>
                                        </div>
                                        <!-- <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Order Number</label>
                                                <input  type="text" name="m_order_no" class="form-control">
                                            </div>
                                        </div> -->
                                    </div>

                                    <div id="customer_address"></div>
                                    <!-- <div class="col-md-6">
                                        <label for="attn_name">ATTN</label>
                                        <input type="text" name="attn_name" id="attn_name" class="form-control"
                                            placeholder="Attn">
                                    </div> 

                             <div class="form-group">
                                <label
                                    for="note"><?php echo $this->lang->line('xin_quotation_terms_condition'); ?></label>
                                <textarea class="form-control"
                                    placeholder="<?php echo $this->lang->line('xin_quotation_terms_condition'); ?>"
                                    name="terms_condition"></textarea>
                            </div> -->
                                    <div class="form-group">
                                        <label for="terms">Invoice Date<i class="hrsale-asterisk">*</i></label>
                                        <input type="text" id="invoice_date" name="invoice_date" class="form-control date" placeholder="Invoice Date">
                                    </div>
                                    <div class="form-group">
                                        <label for="payment_term"><?php echo $this->lang->line('xin_payment_term'); ?></label>
                                        <select class="form-control" placeholder="<?php echo $this->lang->line('xin_payment_term'); ?>" name="payment_term" id="terms">
                                            <option value=""><?php echo $this->lang->line('xin_select_one'); ?></option>
                                            <?php foreach ($all_payment_terms->result() as $payment_terms) { ?>
                                                <option value="<?php echo $payment_terms->payment_term_id; ?>"><?php echo $payment_terms->payment_term; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="terms">Due Date<i class="hrsale-asterisk">*</i></label>
                                        <input type="text" name="due_date" id="due_date" class="form-control date" placeholder="Invoice Due Date">
                                    </div>
                                    <div class="p-20">
                                        <div class="table-responsive my-3 purchaseTable">
                                            <table class="table" id="data_table" border="1">
                                                <thead>
                                                    <tr>
                                                        <th>S/N</th>
                                                        <th>Item</th>
                                                        <th>Job Description</th>
                                                        <th>Quantity</th>
                                                        <th>Unit</th>
                                                        <th>Rate</th>
                                                        <th>Amount</th>
                                                        <!-- Add more headers as needed -->
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <!-- Data will be populated here -->
                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- <div class="table-responsive my-3 purchaseTable d-none">
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th>Item</th>
                                                        <th>Job Description</th>
                                                        <th>Unit Price</th>
                                                        <th>Type</th>
                                                        <th>Amount</th>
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
                                        </div> -->
                                        <div class="row d-none">
                                            <div class="col-md-6">

                                            </div>
                                            <div class="col-md-6">

                                                <div class="form-group row" style="margin-bottom: 0;">
                                                    <div class="col-12">
                                                        <label for="sub_total" class="form-label">Sub Total<span class="text-danger">*</span></label>
                                                        <input class="form-control" readonly type="text" name="sub_total" id="sub_total" placeholder="0">
                                                    </div>
                                                </div>

                                                <div class="form-group row" style="margin-bottom: 0;">
                                                    <div class="col-12">
                                                        <input type="checkbox" class="listcheckbox listcheckbox-files filled-in chk-col-light-blue" id="is_gst" name="is_gst" value="1"><label for="is_gst">GST Inclusive</label>
                                                    </div>

                                                    <div class="col-12" id="gst_div">

                                                        <label for="total_gst1" class="form-label">GST</label>
                                                        <select class="form-control" id="total_gst1" name="gst" onchange="totalGSTAmount()">
                                                            <?php foreach ($get_gst  as $gst) { ?>
                                                                <option value="<?php echo $gst->gst; ?>"><?php echo $gst->gst; ?>
                                                                </option>
                                                            <?php } ?>
                                                        </select>
                                                        <!-- <input class="form-control" type="text" value="" id="total_gst1" name="gst"
                                                 placeholder="0" onkeyup="totalGSTAmount()"> -->
                                                    </div>
                                                </div>

                                                <hr>

                                                <div class="form-group row" style="margin-bottom: 0;">
                                                    <div class="col-12">
                                                        <label for="total_amount" class="form-label">Total Amount<span class="text-danger">*</span></label>
                                                        <input class="form-control" readonly type="text" name="total_amount" value="" id="total_amount1" placeholder="0">
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="terms">Terms & Condition</label>

                                        <script src="<?php echo base_url('assets/ckeditor.js')?>"></script>
                                        <?php $query=$this->db->get('xin_termsandcond')->result();?>
                                        <textarea name="cterm" class="form-control" id="editor1" cols="30" rows="10"><?php echo $query[0]->term?></textarea>
                                        <script>
                                            ClassicEditor.create(document.querySelector('#editor1')).then(editor => {
                                                console.log(editor);
                                            }).catch(error => {
                                                console.error(error);
                                            });
                                        </script>
                                    </div>
                                </div>


                            </div>
                        </div>
                        <div class="form-actions box-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal"><?php echo $this->lang->line('xin_close'); ?></button>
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
            <?php echo $this->lang->line('xin_invoices_title'); ?> </h3>
    </div>
    <div class="box-body">
        <div class="box-datatable table-responsive">
            <table class="datatables-demo table table-striped table-bordered" id="xin_table">
                <thead>
                    <tr>
                        <th><?php echo $this->lang->line('xin_action'); ?></th>
                        <th>Invoice No</th>
                        <th><?php echo $this->lang->line('xin_project'); ?></th>
                        <th><?php echo $this->lang->line('xin_customer'); ?></th>
                        <th><?php echo $this->lang->line('xin_created_date'); ?></th>
                        <!-- <th>Status</th> -->


                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $("#terms").on("change", function() {
            var invoice_date = $("#invoice_date").val();

            var term_text = $("#terms option:selected").text();
            term_text = parseInt(term_text.replace("days", ""));

            var date = new Date(invoice_date.split("-").reverse().join("-"));
            //alert(date);return false;
            date.setDate(date.getDate() + term_text);
            // alert(date);return false;
            var month = date.getMonth() + 1;
            var day = date.getDate();

            var output = (day < 10 ? '0' : '') + day + '-' + (month < 10 ? '0' : '') + month + '-' + date.getFullYear();
            $('#due_date').val(output);


        });

        $("#is_gst").change(function() {
            if (this.checked) {
                $("#gst_div").hide();
            } else {
                $("#gst_div").show();


            }
        });
        var counter = 0;
        $("#task_div").hide();
        var input = $('.timepicker_m').clockpicker({
            placement: 'bottom',
            align: 'left',
            autoclose: true,
            'default': 'now'
        });

        // $('#addButton1').on('click', function() {
        //     var number = $('.AddItem tr').length;
        //     var item = number + 1;
        //     $('.AddItem').append(`
        //             <tr>
        //             <td style="min-width:130px">
        //                     <label>` + item + `<label>
        //                 </td>
        //                 <td style="min-width:500px">
        //                     <textarea name="description[]" id="description${++$('.AddItem tr').length}" placeholder="Description" style="width:500px"></textarea>
        //                 </td>
        //                 <td style="min-width:200px">
        //                     <input type="number" min="0" id="cost${++$('.AddItem tr').length}"  class="form-control calculate" name="cost[]" id="cost_` + item + `" placeholder="Cost" onkeyup="calculation(${++$('.AddItem tr').length})">
        //                 </td>
        //                 <td style="min-width:200px">
        //                      <select class="packing_dropdown form-control select22" name="type_id[]" id="type_id_` + item + `" onchange="get_type('` + item + `');">
        //                         <option value="">Select Type</option>
        //                         <option value="add">Addition</option>
        //                         <option value="subtraction">Subtraction</option>

        //                     </select>
        //                 </td>

        //                 <td style="min-width:200px">
        //                     <input type="text" name="amount[]" id="amount` + item + `"  placeholder="Total Amount" class="calculate form-control" onkeyup="calculation(${++$('.AddItem tr').length})">
        //                 </td>

        //                 <td>
        //                     <button type="button" name="clear" id="clear" class="btn btn-danger remove-input-field"><i class="ti-trash"></i></button>
        //                 </td>
        //             </tr>
        //         `);

        // });

    });
    $(document).on('click', '.remove-input-field', function() {
        $(this).parents('tr').remove();

        updateCalculationPQ();
    });

    function updateCalculationPQ() {

        var total = 0;
        var total_tax = 0;
        var untaxed = 0;
        var total_amount = 0;
        var tax = parseFloat($('#tax').val());

        $('#vendor_items_table1 > tr').each(function() {

            total_amount += parseFloat($(this).find('input[name="amount[]"]').val());

        });

        if ($('#tax_inclusive1').prop('checked') == true) {
            total_tax = (parseFloat(total_amount) * tax) / 100;
            total = total_amount + total_tax;
        } else {
            total = total_amount;
        }

        $('#sub_total').val(total_amount.toFixed(2));

        $('#total_gst1').val(total_tax.toFixed(2));

        $('#total_amount1').val(total.toFixed(2));

    }

    function calculation(id) {
        var total = 0;
        var total_tax = 0;
        var final_total = 0;
        var total_amount = 0;

        var unit_price = $("#cost" + id).val();
        var type = $("#type_id_" + id + " option:selected").text();
        var cost = $("#cost" + id).val();
        if (type == "Select Type" || type == "Addition") {
            $("#amount" + id).val("+" + cost)
        } else {
            $("#amount" + id).val("-" + cost)
        }

        // var total = parseFloat(unit_price) * parseFloat(quantity);
        // if (total > 0) {
        //     $("#amount" + id).val(total);
        // } else {
        //     $("#amount" + id).val('0');
        // }





        $('#vendor_items_table1 > tr').each(function() {

            total_amount += parseFloat($(this).find('input[name="amount[]"]').val());

        });

        // if($('#tax_inclusive1').prop('checked') == true){
        //     total_tax = (parseFloat(total_amount)*tax)/100;
        //     total = total_amount+total_tax;
        // }else{
        //     total = total_amount;
        // }
        //var tax = parseFloat($('#total_gst1').val());
        //var tax = parseFloat($("#total_gst1 option:selected").text());
        // if (tax > 0) {
        //     var final_total = total_amount + total_amount * (tax / 100);

        // } else {
        //     var final_total = total_amount;
        // }
        var final_total = total_amount;
        $('#sub_total').val(total_amount.toFixed(2));

        $('#total_gst1').val(total_tax.toFixed(2));

        $('#total_amount1').val(final_total.toFixed(2));
    }

    // function totalGSTAmount() {
    //     var total_amount = parseFloat($('#sub_total').val());
    //     var tax = parseFloat($("#total_gst1 option:selected").text());
    //     var total = total_amount + total_amount * (tax / 100);
    //     $('#total_amount1').val(total);
    // }
    // jQuery("#project_id").change(function() {

    //     jQuery.get(base_url + "/get_invoice_customer_address/" + jQuery(this).val(), function(data, status) {
    //         jQuery('#customer_address').html(data);
    //     });

    // });

    function get_type(id) {
        var total = 0;
        var total_tax = 0;
        var final_total = 0;
        var total_amount = 0;

        var type = $("#type_id_" + id + " option:selected").text();
        var cost = $("#cost" + id).val();
        if (type == "Select Type" || type == "Addition") {
            $("#amount" + id).val("+" + cost)
        } else {
            $("#amount" + id).val("-" + cost)
        }

        $('#vendor_items_table1 > tr').each(function() {

            total_amount += parseFloat($(this).find('input[name="amount[]"]').val());

        });

        var tax = parseFloat($("#total_gst1 option:selected").text());
        if (tax > 0) {
            var final_total = total_amount + total_amount * (tax / 100);

        } else {
            var final_total = total_amount;
        }
        $('#sub_total').val(total_amount.toFixed(2));

        $('#total_gst1').val(total_tax.toFixed(2));

        $('#total_amount1').val(final_total.toFixed(2));
    }

    // 26-dec-2023 Braincave code by developer

    // 26-dec-2023 Braincave code by developer

    $(document).ready(function() {
        $(document).on("change", "#total_gst1", function() {

            totalGSTAmount();

        });

        $(document).on("change", "#quotation_no", function() {
            var quotation_id = $(this).val();

            $.ajax({
                url: $("#invoice_url").val() + "/" + quotation_id,
                type: "POST",
                success: function(response) {
                    console.log(response);
            // Populate client dropdown
            $("#client_id").val(response.client_project[0].bill_clientid).trigger('change');
            // Populate project dropdown
            $("#project_id").val(response.client_project[0].bill_projectid).trigger('change');
                
                    var i = 1;
                    $("#data_table tbody").empty();

                    $.each(response.records, function(key, value) {

                        $("#data_table tbody").append(
                            "<tr>" +
                            "<td>" + i + "</td>" +
                            "<td>" + value['item'] + "</td>" +
                            "<td width='400px'>" + value['lineitem_description'] + "</td>" +
                            "<td>" + value['lineitem_quantity'] + "</td>" +
                            "<td>" + value['lineitem_unit'] + "</td>" +
                            "<td>" + value['lineitem_rate'] + "</td>" +
                            "<td>" + (Number(value['lineitem_quantity']) * Number(value['lineitem_rate'])) + "</td>" +
                            "</tr>"
                        );
                        i++;
                    });

                    // Append Sub Total and GST after iterating through all items
                    $("#data_table tbody").append(
                        "<tr >" +
                        "<td colspan='4'></td>" +
                        "<td>Sub Total</td>" +
                        "<td id='sub_total'>" + response.sum + "</td>" +
                        "</tr>" +
                        "<tr>" +
                        "<td colspan='4'></td>" +
                        "<td id='gst_id'>GST " + // "GST" text followed by the select element
                        "<select class='form-control-sm' id='total_gst1' name='gst'><option value='0'>Select GST</option>" +
                        <?php foreach ($get_gst as $gst) { ?> "<option value='<?php echo $gst->gst; ?>'><?php echo $gst->gst; ?></option>" +
                        <?php } ?> "</select>" +
                        "</td>" +
                        "<td id='gst_amount'></td>" +
                        "</tr>" +
                        "<tr>" +
                        "<td colspan='4'></td>" +
                        "<td>Grand Total</td>" +
                        "<td id='total_amount1'>" + response.sum + "</td>" +
                        "</tr>"
                    );


                    // Set grand total value initially
                    totalGSTAmount();
                }
            });
        });
    });

    function totalGSTAmount() {
        var total_amount = parseFloat($('#sub_total').text());
        var tax = parseFloat($("#total_gst1").val());

        if (isNaN(tax) || tax === 0) { // If GST is not selected or 0
            $('#gst_amount').text('0'); // Display 0 for GST amount
            $('#total_amount1').text(parseFloat($('#sub_total').text())); // Set subtotal as grand total
        } else {
            var gst_amount = total_amount * (tax / 100);
            var total = total_amount + gst_amount;
            // Round values to 2 decimal places
            gst_amount = gst_amount.toFixed(2);
            total = total.toFixed(2);
            $('#gst_amount').text(gst_amount);
            $('#total_amount1').text(total);
            $('#grand_total').text(total);
        }
    }
</script>
