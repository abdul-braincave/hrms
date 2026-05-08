<?php
defined('BASEPATH') or exit('No direct script access allowed');
if (isset($_GET['jd']) && isset($_GET['payable_id']) && $_GET['data'] == 'payable') {

?>
    <?php $system = $this->Xin_model->read_setting_info(1); ?>
    <?php $session = $this->session->userdata('username'); ?>
    <?php $user_info = $this->Xin_model->read_user_info($session['user_id']); ?>
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">×</span>
        </button>
        <h4 class="modal-title" id="edit-modal-data">Payable Info.</h4>
    </div>
    <?php $attributes = array('name' => 'edit_payable', 'id' => 'edit_payable', 'autocomplete' => 'off', 'class' => 'm-b-1'); ?>
    <?php $hidden = array('_method' => 'EDIT', '_token' => $_GET['payable_id'], 'ext_name' => $_GET['payable_id']); ?>
    <?php echo form_open_multipart('admin/payable/update', $attributes, $hidden); ?>
    <div class="modal-body">
        <div class="row">
            <input type="hidden" name="edit_type" value="payable">
            <input type="hidden" name="payable_id" value="<?php echo $_GET['payable_id']; ?>">
            <input type="hidden" name="purchase_order_id" value="<?php echo $purchase_order_id; ?>">
            <!-- <div class="col-md-12">
                <div class="form-group">
                    <label for="total_amount">Total Amount:</label>
                    <label><?php echo $po_gt; ?> </label>
                </div>
            </div> -->
            <div class="col-md-12">
                <div class="form-group">
                    <!-- <label for="total_amount">Product Total :</label>
                    <label><?php echo $po_gt; ?></label><br>
                    <label>GST <?php echo "(" . $gst_on_total . "%):" ?> <?php echo "s$ " . $gst_num ?></label><br> -->
                    <label id="after_gst_po_gt">Total Amount: <?php echo "s$ " . $po_gt ?></label>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <label for="paid_amount">Paid Amount:</label>
                    <label><?php echo $total_paid_amount[0]->paid_amount; ?></label>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <label for="total_amount">Remaining Amount:</label>
                    <p id="remaining_amount1"></p>
                    <input type="hidden" name="hdn_remaining_amount1" id="hdn_remaining_amount1">
                </div>
            </div>
            <?php if ($attachment == "") { ?>
            <div class="col-md-6">
                <div class="form-group">
                <input type="file" class="form-control-file" id="payment_picture_edit" name="payment_picture_edit">
                </div>
            </div>
            <?php }?>
            <div class="col-md-12">
                <div class="form-group">
                    <label for="invoice_no">Purchase Invoice No.</label>
                    <input type="text" name="invoice_no1" id="invoice_no1" class="form-control" placeholder="Invoice No." value="<?php echo $invoice_no; ?>">
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <label for="amount">Amount</label>
                    <input type="text" name="amount1" id="amount1" class="form-control" placeholder="Amount" oninput="calculation_payable()">
                </div>
            </div>
            <!-- <div class="col-md-12">
                <input type="checkbox" class="listcheckbox listcheckbox-files filled-in chk-col-light-blue" id="is_payable_gst1" name="is_payable_gst1" value="1" <?php echo (($is_gst_inclusive == '1') ? 'checked' : ''); ?>><label for="is_payable_gst1">GST
                    Inclusive</label>
            </div> -->
            <!-- <div class="col-md-12" id="payable_gst_div1"> -->

            <!-- <label for="total_gst1" class="form-label">GST</label>
                <select class="form-control select22" id="payable_total_gst1" name="payable_gst1" onchange="totalGSTAmount()">
                    <option value="0">Select GST</option>
                    <?php foreach ($get_gst->result() as $gst) { ?>
                        <option value="<?php echo $gst->gst; ?>" <?php echo (($gst->gst == $gst) ? 'selected' : ''); ?>>
                            <?php echo $gst->gst; ?></option>
                    <?php } ?>
                </select> -->
            <!-- <input class="form-control" type="text" value="" id="u_total_gst1" name="u_total_gst1"
                                placeholder="0" value="<?php //echo (($gst >0)?$gst:0) ;
                                                        ?>" onkeyup="totalGSTAmount()"> -->
            <!-- </div> -->
            <div class="col-md-12">
                <div class="form-group">
                    <label for="payable_total_amount">Total Amount</label>
                    <input type="text" name="payable_total_amount1" id="payable_total_amount1" class="form-control" placeholder="Total Amount" value="<?php echo $total; ?>">
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <label>Payment Details</label>
                    <textarea class="form-control" name="pay_detail1"><?php echo $pay_detail ?></textarea>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <label>Remark</label>
                    <textarea class="form-control" name="remark1"><?php echo $remark ?></textarea>
                </div>
            </div>


            <div class="col-md-12">
                <div class="form-group">
                    <label for="due_date">Due Date</label>
                    <input class="form-control date" id="due_date1" placeholder="Due date" name="due_date1" id="due_date" type="text" value="<?php echo $due_date; ?>">
                </div>
            </div>

            <div class="col-md-12">
                <label for="payment_type"><?php echo $this->lang->line('xin_payment_type'); ?></label>

                <select class="form-control" placeholder="<?php echo $this->lang->line('xin_payment_type'); ?>" name="payment_type1">
                    <option value="">Select Payment Method</option>
                    <?php foreach ($get_payment_methods as $methods) { ?>
                        <option value="<?php echo $methods->method_name; ?>" <?php echo (($methods->payment_method_id == $payment_type) ? "selected" : ""); ?>>
                            <?php echo $methods->method_name; ?></option>
                    <?php } ?>
                </select>
            </div>

            <!-- <div class="col-12">
                <label for="status" class="form-label">Status</label>
                <select class="form-control" id="status" name="status">
                    <option value="paid" <?php echo (($status == "paid") ? "selected" : ""); ?>>Paid</option>
                    <option value="unpaid" <?php echo (($status == "unpaid") ? "selected" : ""); ?>>Unpaid</option>
                    <option value="overdue" <?php echo (($status == "overdue") ? "selected" : ""); ?>>Overdue</option>

                </select>
               
            </div> -->
            <?php if (count($get_payables_list) > 0) { ?>
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="total_amount">Payment Transaction Details</label>
                        <table class="table table-bordered">
                            <tr>
                                <th>Invoice Number</th>
                                <th>Paid Amount</th>
                                <th>Paid Date Time</th>
                                <th>Payment Mode</th>
                                <th>Remark</th>

                            </tr>
                            <?php
                            foreach ($get_payables_list as $r) {
                            ?>
                                <tr>
                                    <td><?php echo $r->invoice_no; ?></td>
                                    <td><?php echo $r->total; ?></td>
                                    <td><?php echo $r->modified_datetime; ?></td>
                                    <td><?php echo $r->payment_type ?></td>
                                    <td><?php echo $r->remark; ?></td>


                                </tr>
                            <?php
                            }
                            ?>
                        </table>
                    </div>
                </div>
            <?php } ?>






            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal"><?php echo $this->lang->line('xin_close'); ?></button>
                <button type="submit" class="btn btn-primary"><?php echo $this->lang->line('xin_update'); ?></button>
            </div>
            <?php echo form_close(); ?>

        <?php } else { ?>
            <style>
                #ajax_modal_view {
                    width: 1100px !important;
                    margin-left: -190px;
                }
            </style>
            <div class="modal-body">
                <div class="row">
                    <input type="hidden" name="edit_type" value="payable">
                    <input type="hidden" name="payable_id" value="<?php echo $_GET['payable_id']; ?>">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="total_amount">Payable Total Amount:</label>
                            <label><?php echo $po_gt; ?></label><br>
                            <!-- <label>GST <?php echo "(" . $gst_on_total . "%):" ?> <?php echo "s$ " . $gst_num ?></label><br>
                            <label>Grand Total: <?php echo "s$ " . $po_gt ?></label> -->
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="paid_amount">Total Paid Amount:</label>
                            <label><?php echo (($total_paid_amount[0]->paid_amount)); ?></label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="invoice_no">Purchase Invoice No.:</label>
                            <label><?php echo $invoice_no; ?> </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <!-- <div class="form-group">
                            <label for="amount">Amount:</label>
                            <label><?php echo $amount; ?> </label>
                        </div> -->
                        <div class="form-group">
                            <label for="amount">Remaining Amount:</label>
                            <label><?php echo ($po_gt - ($total_paid_amount[0]->paid_amount)); ?> </label>
                        </div>
                    </div>
                    <!-- <div class="col-md-12">
                        <?php if ($is_gst_inclusive != "1") { ?>
                            <label for="total_gst1" class="form-label">GST:</label>
                            <label><?php echo $gst; ?></label>
                        <?php } ?> -->

                    <!-- <input class="form-control" type="text" value="" id="u_total_gst1" name="u_total_gst1"
                                placeholder="0" value="<?php //echo (($gst >0)?$gst:0) ;
                                                        ?>" onkeyup="totalGSTAmount()"> -->
                    <!-- </div> -->
                    <!-- <div class="col-md-12">
                        <div class="form-group">
                            <label for="payable_total_amount">Total Amount:</label>
                            <label><?php echo $total; ?></label>
                        </div>
                    </div> -->
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="due_date">Due Date:</label>
                            <label><?php echo $due_date; ?></label>
                        </div>
                    </div>

                    <!-- <div class="col-md-12">
                        <label for="payment_type"><?php echo $this->lang->line('xin_payment_type'); ?>:</label>


                        <?php foreach ($get_payment_methods as $methods) { ?>
                            <?php if ($methods->payment_method_id == $payment_type) { ?>
                                <label><?php echo $methods->method_name; ?></label>
                            <?php } ?>
                        <?php } ?>

                    </div> -->

                    <div class="col-12">
                        <label for="status" class="form-label">Status:</label>
                        <label><?php echo ucfirst($status); ?></label>

                        </select>
                        <!-- <input class="form-control" type="text" value="" id="total_gst1" name="gst"
                                            placeholder="0" onkeyup="totalGSTAmount()"> -->
                    </div>

                    <?php if ($attachment != "") { ?>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="due_date">Attachment:</label>
                                <label><a href="<?php echo base_url() . 'uploads/payment/' . $attachment; ?>">View Here</a></label>
                            </div>
                        </div>
                    <?php } ?>
                    <!-- <div class="col-md-12">
                        <div class="form-group">
                            <label for="remaining_amount1">Remaining Amount:</label>
                            <p id="remaining_amount1"><?php //echo ($total_amount - (($total_paid_amount[0]->paid_amount) + ($amount))) 
                                                        ?></p>
                            <input type="hidden" name="hdn_remaining_amount1" id="hdn_remaining_amount1">
                        </div>
                    </div> -->

                    <?php if (count($get_payables_list) > 0) { ?>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="total_amount">Payment Transaction Details</label>
                                <table class="table table-bordered">
                                    <tr>
                                        <th>Invoice Number</th>
                                        <th>Paid Amount</th>
                                        <th>Paid Date Time</th>
                                        <th>Payment Mode</th>
                                        <th>Remark</th>

                                    </tr>
                                    <?php
                                    foreach ($get_payables_list as $r) {
                                    ?>
                                        <tr>
                                            <td><?php echo $r->invoice_no; ?></td>
                                            <td><?php echo $r->total; ?></td>
                                            <td><?php echo $r->modified_datetime; ?></td>
                                            <td><?php echo $r->payment_type ?></td>
                                            <td><?php echo $r->remark; ?></td>


                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </table>
                            </div>
                        </div>
                    <?php } ?>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal"><?php echo $this->lang->line('xin_close'); ?></button>

                    </div>
                <?php } ?>
                <script>
                    $(document).ready(function() {
                        // debugger
                        var total_amount = '<?php echo $po_gt; ?>';
                        var pay_amount = $("#amount1").val();
                        var paid_amount = '<?php echo $total_paid_amount[0]->paid_amount; ?>';

                        var remaining_amount = parseFloat(total_amount) - parseFloat(paid_amount);

                        $("#hdn_remaining_amount1").val(remaining_amount);
                        $("#remaining_amount1").text(remaining_amount);
                        $("#payable_total_amount1").val(pay_amount);

                        <?php if ($is_gst_inclusive == '1') { ?>
                            $("#payable_gst_div1").hide();

                        <?php } else { ?>
                            $("#payable_gst_div1").show();

                        <?php } ?>
                        $("#is_payable_gst1").change(function() {
                            if (this.checked) {
                                $("#payable_gst_div1").hide();
                                var total_amount = parseFloat($('#amount1').val());
                                $('#total_amount1').val(total_amount);
                            } else {
                                $("#payable_gst_div1").show();
                                var total_amount = parseFloat($('#amount1').val());

                                var tax = parseFloat($("#payable_total_gst1 option:selected").text());
                                var total = total_amount + total_amount * (tax / 100);

                                $('#payable_total_amount1').val(total);

                            }
                        });




                    });

                    // function calculation() {
                    //     var pay_amount = 0;
                    //     var total_amount = '<?php echo $total_amount; ?>';

                    //     var pay_amount = $("#amount1").val();
                    //     var tmp_pay_amount = $("#payable_total_amount").val(pay_amount);
                    //     var final_pay_amount = $("#payable_total_amount").val();


                    //     var paid_amount = '<?php echo (($total_paid_amount[0]->paid_amount > 0) ? $total_paid_amount[0]->paid_amount : 0); ?>';
                    //     //var remaining_amount=  $("#hdn_remaining_amount").val();


                    //     if (parseFloat(pay_amount) != NaN && parseFloat(pay_amount) > 0) {

                    //         var remaining_amount = parseFloat(total_amount) - (parseFloat(paid_amount) + parseFloat(final_pay_amount));

                    //     } else {
                    //         var remaining_amount = parseFloat(total_amount) - parseFloat(paid_amount);
                    //     }

                    //     $("#remaining_amount").text(remaining_amount);
                    // }

                    function totalGSTAmount() {
                        var pay_total_amount = 0;
                        var total_amount = '<?php echo $po_gt; ?>';
                        var paid_amount = '<?php echo (($total_paid_amount[0]->paid_amount > 0) ? $total_paid_amount[0]->paid_amount : 0); ?>';

                        var pay_total_amount = parseFloat($('#amount1').val());

                        var tax = parseFloat($("#payable_total_gst1 option:selected").text());
                        var total = pay_total_amount + pay_total_amount * (tax / 100);

                        var remaining_amount = parseFloat(total_amount) - parseFloat(paid_amount);
                        $("#hdn_remaining_amount1").val(remaining_amount);
                        $("#remaining_amount1").text(remaining_amount);
                    }

                    function calculation_payable() {
                        var pay_amount = 0;
                        var total_amount = '<?php echo $po_gt; ?>';
                        pay_amount = $("#amount1").val();
                        $("#payable_total_amount1").val(pay_amount); // Adjusted this line

                        var final_amount = $("#payable_total_amount1").val();
                        var paid_amount = '<?php echo $total_paid_amount[0]->paid_amount; ?>';
                        var remaining_amount = $("#hdn_remaining_amount1").val();

                        if (!isNaN(parseFloat(pay_amount)) && parseFloat(pay_amount) > 0) {
                            remaining_amount = parseFloat(total_amount) - (parseFloat(paid_amount) + parseFloat(final_amount));
                        } else {
                            remaining_amount = parseFloat(total_amount) - parseFloat(paid_amount);
                        }

                        $("#remaining_amount1").text(remaining_amount);
                    }
                </script>

                <script>
                    $("#edit_payable").submit(function(e) {
                        /*Form Submit*/
                        var fd = new FormData(this);
                        var remaining_amount1 = $('#remaining_amount1').text();
                        var agst_po_t = $('#after_gst_po_gt').text();
                        var t = parseFloat(agst_po_t.match(/\d+/)[0]);
                        var obj = $(this),
                            action = obj.attr('name');
                        fd.append('a_gst_po_gt', t)
                        fd.append("remaining_amount1", remaining_amount1);
                        fd.append("is_ajax", 1);
                        fd.append("data", 'edit_payable');
                        fd.append("type", 'payable');
                        fd.append("form", action);

                        e.preventDefault();

                        $('.save').prop('disabled', true);
                        $('.icon-spinner3').show();
                        $.ajax({
                            type: "POST",
                            // url: e.target.action,
                            url: base_url + "/update",

                            data: fd,
                            contentType: false,
                            cache: false,
                            processData: false,
                            success: function(JSON) {
                                if (JSON.error != '') {
                                    toastr.error(JSON.error);
                                    $('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
                                    $('.save').prop('disabled', false);
                                    $('.icon-spinner3').hide();
                                } else {
                                    var xin_table = $('#xin_table').dataTable({
                                        "bDestroy": true,
                                        "ajax": {
                                            url: base_url + "/payable_list/",
                                            type: 'GET',

                                        },

                                    });
                                    xin_table.api().ajax.reload(function() {
                                        toastr.success(JSON.result);
                                    }, true);
                                    $('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
                                    $('.icon-spinner3').hide();
                                    $('.edit-modal-data').modal('toggle');
                                    $('.save').prop('disabled', false);
                                }
                            },
                            error: function() {
                                toastr.error(JSON.error);
                                $('input[name="csrf_hrsale"]').val(JSON.csrf_hash);

                            }
                        });
                    });
                </script>