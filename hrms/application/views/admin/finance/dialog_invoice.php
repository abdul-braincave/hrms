<head>
    <!-- Include jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <!-- Include jQuery UI -->
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

</head>
<?php
defined('BASEPATH') or exit('No direct script access allowed');
if (isset($_GET['jd']) && isset($_GET['invoice_id']) && $_GET['data'] == 'invoice') {
?>
    <?php $system = $this->Xin_model->read_setting_info(1); ?>
    <?php $session = $this->session->userdata('username'); ?>
    <?php $user_info = $this->Xin_model->read_user_info($session['user_id']); ?>
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">×</span>
        </button>
        <h4 class="modal-title" id="edit-modal-data"><?php echo $this->lang->line('xin_invoice_edit'); ?></h4>
    </div>
    <?php $attributes = array('name' => 'edit_invoice', 'id' => 'edit_invoice', 'autocomplete' => 'off', 'class' => 'm-b-1'); ?>
    <?php $hidden = array('_method' => 'EDIT', '_token' => $_GET['invoice_id'], 'ext_name' => $_GET['invoice_id']); ?>
    <?php echo form_open('admin/finance/update_invoice/' . $_GET["invoice_id"], $attributes, $hidden); ?>
    <div class="box-body">
        <div class="form-body">

            <div class="row">
                <div class="col-md-12">

                    <div class="form-group">
                        <input type="hidden" name="" id="invoice_url" value="<?php echo base_url('admin/Finance/related_data') ?>">
                        <input type="hidden" name="grandtotal" id="totals" />
                        <input type="hidden" name="invoice_id" id="invoice_id" value="<?= $invoice_id ?>" />
                        <input type="hidden" name="estimate_id" id="estimate_id" value="<?= $estimate_id[0]->bill_estimateid ?>" />


                        <label for="quotation_no"><?php echo "Quotation Number" ?>
                            <i class="hrsale-asterisk">*</i>
                        </label>

                        <select class="form-control" name="quotation_no" id="quotation_no" data-plugin="xin_select" data-placeholder="<?php echo $this->lang->line('xin_customer'); ?>">
                            <option value=""><?php echo $this->lang->line('xin_select_one'); ?></option>
                            <?php foreach ($all_quotation as $estimate) { ?>
                                <option value="<?php echo $estimate->bill_estimateid; ?>" <?= ($estimate->quotation_no == $quotation_no) ? "selected" : " " ?>>
                                    <?php echo $estimate->quotation_no; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="client_id"><?php echo $this->lang->line('xin_customer'); ?>
                            <i class="hrsale-asterisk">*</i>
                        </label>
                        <select class="form-control" name="client_id" id="client_id" data-plugin="xin_select" data-placeholder="<?php echo $this->lang->line('xin_customer'); ?>">
                            <option value=""><?php echo $this->lang->line('xin_select_one'); ?></option>
                            <?php foreach ($all_customer as $crm) { ?>
                                <option value="<?php echo $crm->client_id; ?>" <?= ($crm->client_id == $client_id) ? "selected" : " " ?>>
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
                                <option value="<?php echo $project->project_id; ?>" <?= ($project->project_id == $project_id) ? "selected" : " " ?>>
                                    <?php echo $project->project_title; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="terms">Invoice Date<i class="hrsale-asterisk">*</i></label>
                        <input type="text" id="invoice_date" name="invoice_date" class="form-control date" placeholder="Invoice Date" value="<?= $invoice_date ?>">
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>DO Number</label>
                                <input type="text" name="m_do_no1" value="<?php echo $m_do_no ?>" class="form-control">
                            </div>
                        </div>
                        <!-- <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Order Number</label>
                                                <input  type="text" name="m_order_no1" value="<?php echo $m_order_no ?>" class="form-control">
                                            </div>
                                        </div> -->
                    </div>
                    <div class="form-group">
                        <label for="payment_term"><?php echo $this->lang->line('xin_payment_term'); ?></label>
                        <select class="form-control" placeholder="<?php echo $this->lang->line('xin_payment_term'); ?>" name="payment_term" id="terms">
                            <option value=""><?php echo $this->lang->line('xin_select_one'); ?></option>
                            <?php foreach ($all_payment_terms->result() as $payment_terms) { ?>
                                <option value="<?php echo $payment_terms->payment_term_id; ?>" <?= ($payment_terms->payment_term_id == $terms) ? "selected" : " " ?>><?php echo $payment_terms->payment_term; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="terms">Due Date<i class="hrsale-asterisk">*</i></label>
                        <input type="text" name="due_date" id="due_date" class="form-control date" placeholder="Invoice Due Date" value="<?= $invoice_due_date ?>">
                    </div>
                    <div class="form-group">
                        <label for="terms">Terms & Condition</label>

                        <script src="<?php echo base_url('assets/ckeditor.js') ?>"></script>
                        <textarea name="cterm5" class="form-control" id="editor2" cols="30" rows="10"><?php echo $cond_term ?></textarea>
                        <script>
                            ClassicEditor.create(document.querySelector('#editor2')).then(editor => {
                                console.log(editor);
                            }).catch(error => {
                                console.error(error);
                            });
                        </script>
                    </div>
                    <div class="p-20">
                        <div class="table-responsive my-3 purchaseTable">
                            <table class="table" id="data_table1" border="1">
                                <thead>
                                    <tr>
                                        <th>S/N</th>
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
                    </div>
                    <div class="form-actions box-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" id="closee"><?php echo $this->lang->line('xin_close'); ?></button>
                        <button type="submit" class="btn btn-primary">
                            <?php echo $this->lang->line('xin_save'); ?> </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php echo form_close(); ?>
<?php } ?>
<script>
    function totalGSTAmount() {
        var total_amount = parseFloat($('#u_sub_total').val());
        var tax = parseFloat($("#u_total_gst1 option:selected").text());
        var total = total_amount + total_amount * (tax / 100);
        $('#u_total_amount').val(total);
    }
    // jQuery("#u_project_id").change(function() {
    //     jQuery("#client_address").hide();
    //     jQuery("#attn_name").hide();
    //     jQuery("#u_term_condition").hide();
    //     jQuery.get(base_url + "/get_customer_address/" + jQuery(this).val(), function(data, status) {
    //         jQuery("#u_customer_address").show();
    //         jQuery('#u_customer_address').html(data);
    //     });
    // });


    $("#edit_invoice").submit(function(e) {
        var sub_total12 = $('#sub_total1').text();
        var total_gstr2 = $('#total_gstr').val();
        var gst_amount12 = $('#gst_amount1').text();
        var total_amountr2 = $('#total_amountr').text();
        var fd = new FormData(this);
        var obj = $(this),
            action = obj.attr('name');
        fd.append("is_ajax", 1);
        fd.append("edit_type", 'invoice');
        fd.append("form", action);

        e.preventDefault();
        var obj = $(this),
            action = obj.attr('name');
        $('.save').prop('disabled', true);
        $('.icon-spinner3').show();
        $.ajax({
            type: "POST",
            url: base_url + "/update_invoice",
            data: obj.serialize() + "&sub_total1=" + sub_total12 +
                "&total_gstr=" + total_gstr2 +
                "&gst_amount1=" + gst_amount12 +
                "&total_amountr=" + total_amountr2 +
                "&is_ajax=1&edit_type=invoice&form=" + action,
            cache: false,
            success: function(JSON) {
                if (JSON.error != '') {
                    toastr.error(JSON.error);
                    $('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
                    $('.save').prop('disabled', false);
                    $('.icon-spinner3').hide();
                } else {
                    // Close the modal after successful form submission
                    $('#closee').click();
        
                        toastr.success(JSON.result);

                   
                    $('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
                    
                }
            }
        });
    });
</script>
<script>
    $(document).ready(function() {
        // Trigger GST calculation on document ready and GST change
        totalGSTAmount1();


        function fetchQuotationData(quotation_id) {
            $.ajax({
                url: $("#invoice_url").val() + "/" + quotation_id,
                type: "POST",
                success: function(response) {
                    $("#totals").val(response.sum);
                    var i = 1;
                    var tableBody = $("#data_table1 tbody");
                    tableBody.empty();
                    $.each(response.records, function(key, value) {
                        console.log(value['lineitem_description']);
                        $("#data_table1 tbody").append(
                            "<tr>" +
                            "<td>" + i + "</td>" +
                            "<td>" + value['lineitem_description'] + "</td>" +
                            "<td>" + value['lineitem_quantity'] + "</td>" +
                            "<td>" + value['lineitem_unit'] + "</td>" +
                            "<td>" + value['lineitem_rate'] + "</td>" +
                            "<td>" + (Number(value['lineitem_quantity']) * Number(value['lineitem_rate'])) + "</td>" +
                            "</tr>"
                        );
                        i++;
                    });
                    $("#data_table1 tbody").append(
                        "<tr >" +
                        "<td colspan='4'></td>" +
                        "<td>Sub Total</td>" +
                        "<td id='sub_total1'>" + response.sum + "</td>" +
                        "</tr>" +
                        "<tr>" +
                        "<td colspan='4'></td>" +
                        "<td id='gst_id'>GST " + // "GST" text followed by the select element
                        "<select class='form-control-sm' id='total_gstr' name='gst'><option value='0'>Select GST</option>" +
                        <?php foreach ($get_gst as $gst1) { ?> "<option value='<?php echo $gst1->gst; ?>' <?php if ($gst1->gst == $gst) {
                                                                                                                echo "selected";
                                                                                                            } ?>><?php echo $gst1->gst; ?></option>" +
                        <?php } ?> "</select>" +
                        "</td>" +
                        "<td id='gst_amount1'></td>" +
                        "</tr>" +
                        "<tr>" +
                        "<td colspan='4'></td>" +
                        "<td>Grand Total</td>" +
                        "<td id='total_amountr'>" + response.sum + "</td>" +
                        "</tr>"
                    );
                    totalGSTAmount1();
                }
            });
        }

        // Initial fetch on document ready
        fetchQuotationData($("#estimate_id").val());

        // Handle change event for quotation number
        $(document).on("change", "#quotation_no", function() {
            var quotation_id = $(this).val();
            fetchQuotationData(quotation_id);
        });
    });
    $(document).on("change", "#total_gstr", function(e) {
        e.preventDefault();



        totalGSTAmount1();

    });

    function totalGSTAmount1() {
        var selectedGST = parseFloat($("#total_gstr").val());
        // Ensure correct element IDs for accessing values
        var subTotal = parseFloat($('#sub_total1').text());


        // Handle cases where GST is not selected or 0
        if (isNaN(selectedGST) || selectedGST === 0) {
            $('#gst_amount1').text('0');
            $('#total_amountr').text(subTotal);
        } else {
            var gstAmount = subTotal * (selectedGST / 100);
            var total = subTotal + gstAmount;

            // Round values to 2 decimal places and update elements
            gstAmount1 = gstAmount.toFixed(2);
            total = total.toFixed(2);
            $('#gst_amount1').empty();
            $('#gst_amount1').text(gstAmount1);
            $('#total_amountr').text(total);
            //   console.log(gstAmount1);
        }
    }
</script>