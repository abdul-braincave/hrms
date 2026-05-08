<div class="row" id="js-trigger-invoices-modal-add-edit" data-payload="{{ $page['section'] ?? '' }}">
    <div class="col-lg-12">
        <input type="hidden" name="total_invoice_amount" value="{{$total_invoice_amount}}">
        <input type="hidden" name="quotation_amount" value="{{$quotation[0]->quotation_amount}}">

        <!--invoice date-->
        <div class="form-group row">
            <label
                class="col-sm-12 col-lg-3 text-left control-label col-form-label required">{{ cleanLang(__('lang.invoice_date')) }}*</label>
            <div class="col-sm-12 col-lg-9">
                <input type="text" class="form-control  form-control-sm pickadate"  id="invoice_date" name="bill_date_add_edit" autocomplete="off"
                    value="{{ runtimeDatepickerDate($invoice->invoice_date ?? '') }}">
                <input class="mysql-date" type="hidden" name="bill_date" id="bill_date_add_edit"
                    value="{{ $invoice->invoice_date ?? '' }}">
            </div>
        </div>
        
        

        <div class="form-group row">
                                <label for="payment_terms" class="col-sm-12 col-lg-3 text-left control-label col-form-label required">Payment Terms
                                </label>
                                <div class="col-sm-12 col-lg-9">
                               <select name="payment_terms" class="form-control" placeholder="Terms" id="terms">

                                    @foreach($payment_terms as $terms):
                                        <option value="{{ $terms->payment_term_id}}" <?php echo (($invoice->terms == $terms->payment_term_id)?'selected':''); ?>>{{$terms->payment_term}}</option>
                                        @endforeach
                               </select>
                            </div>
        </div>
        <!--due date-->
        <div class="form-group row">
            <label
                class="col-sm-12 col-lg-3 text-left control-label col-form-label required">{{ cleanLang(__('lang.due_date')) }}*</label>
            <div class="col-sm-12 col-lg-9">
                <input type="text" id="due_date" class="form-control form-control-sm pickadate" name="bill_due_date_add_edit"
                    autocomplete="off" value="{{ runtimeDatepickerDate($invoice->invoice_due_date ?? '') }}">
                <input class="mysql-date" type="hidden" name="bill_due_date" id="bill_due_date_add_edit"
                    value="{{ $invoice->invoice_due_date ?? '' }}">
            </div>
        </div>
        
        <div class="form-group row">
                                <label for="payment_terms" class="col-sm-12 col-lg-3 text-left control-label col-form-label required">Status
                                </label>
                                <div class="col-sm-12 col-lg-9">
                               <select name="bill_status" class="form-control" placeholder="Terms">
                                        <option value="New" <?php echo (($invoice->bill_status == "New")?'selected':''); ?>>New</option>
                                        <option value="Paid" <?php echo (($invoice->bill_status == "Paid")?'selected':''); ?>>Paid</option>
                                        <option value="Unpaid" <?php echo (($invoice->bill_status == "Unpaid")?'selected':''); ?>>Unpaid</option>
                                
                               </select>
                            </div>
        </div>

        <!--notes-->
        <div class="row">
            <div class="col-12">
                <div><small><strong>* {{ cleanLang(__('lang.required')) }}</strong></small></div>
            </div>
        </div>
        <div class="col-12">

<div class="table-responsive my-3 purchaseTable">
    <table class="table">
        <thead>
            <tr>
                <th>Item</th>
                <th>Job Description</th>
                <th>Cost Price</th>
                <th>Type</th>
                <th>Amount</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody class="AddItem1" id="u_vendor_items_table1">
                    <?php $i=0; foreach($invoice_item as $items){ ?>
                        <tr>
                    <td style="min-width:130px">
                            <label><?php echo ++$i; ?><label>
                        </td>
                        <td style="min-width:500px">
                            <textarea name="u_description[]" class="description" id="u_description<?php echo $i; ?>" placeholder="Description" style="width:500px"><?php echo $items->job_description; ?></textarea>
                        </td>
                        <td style="min-width:200px">
                            <input type="number" min="0" id="u_cost<?php echo $i; ?>"  class="form-control calculate cost" name="u_cost[]" id="u_cost_<?php echo $i; ?>" value="<?php echo $items->cost; ?>" placeholder="Cost" onkeyup="u_calculation(<?php echo $i; ?>)">
                        </td>
                        <td style="min-width:200px">
                             <select class="packing_dropdown form-control select22" class="type" name="u_type_id[]" id="u_type_id_<?php echo $i; ?>" onchange="get_type('<?php echo $i; ?>');">
                                <option value="">Select Type</option>
                                <option value="add" <?php echo(($items->total > 0)?'selected':''); ?>>Addition</option>
                                <option value="subtraction" <?php echo(($items->total < 0)?'selected':''); ?>>Subtraction</option>

                            </select>
                        </td>
                        
                        <td style="min-width:200px">
                            <input type="text"  name="u_amount[]" id="u_amount<?php echo $i; ?>"  placeholder="Total Amount" value="<?php echo $items->total; ?>" class="calculate form-control amount" onkeyup="u_calculation(<?php echo $i; ?>)">
                        </td>
                        
                        <td>
                            <button type="button" name="clear" id="clear" class="btn btn-danger remove-input-field"><i class="ti-trash"></i></button>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th style="border: none !important;">
                            <a href="javascript:void(0)" class="btn-sm btn-success" id="u_addButton2">Add</a>
                        </th>
                    </tr>
                </tfoot>
    </table>
</div>
<div class="row">
    <div class="col-md-6">

    </div>
    <div class="col-md-6">

        <div class="form-group row" style="margin-bottom: 0;">
            <div class="col-12">
                <label for="sub_total" class="form-label">Sub Total<span
                        class="text-danger">*</span></label>
                <input class="form-control" readonly type="text" name="u_sub_total"
                    id="u_sub_total" placeholder="0"  value="{{ $invoice->sub_total }}">
            </div>
        </div>
        <div class="col-12">
                <input type="checkbox" class="listcheckbox listcheckbox-files filled-in chk-col-light-blue" id="is_gst1" name="is_gst_inclusive" value="1" <?php echo(($invoice->is_gst_inclusive == "1")?'checked':'');?>><label for="is_gst1">GST Inclusive</label>
        </div>
        <div class="form-group row" style="margin-bottom: 0;" id="gst_div1">
            <div class="col-12">
                <label for="u_total_gst1" class="form-label">GST</label>
                <select class="form-control" id="u_total_gst1" name="gst"
                    onchange="totalGSTAmount()">
                    <?php foreach($gst as $g){ ?>
                    <option value="<?php echo $g->gst; ?>" <?php echo (($g->gst == $invoice->gst ? 'selected':''));?>><?php echo $g->gst;?>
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
            <label for="total_amount" class="form-label">Total Amount<span
                                    class="text-danger">*</span></label>
                            <input class="form-control" readonly type="text" name="u_total_amount" id="u_total_amount"
                                placeholder="0" value="<?php echo $invoice->total;?>">
            </div>
        </div>

    </div>
</div>
</div>
        <!--recurring notes-->
        <!-- <div class="alert alert-info m-t-10"><i class="sl-icon-refresh text-warning"></i>
            {{ cleanLang(__('lang.recurring_invoice_options_info')) }}</div>
    </div> -->
</div>

<script>
$(document).ready(function() {
    <?php if($invoice->is_gst_inclusive == "1"){ ?>
        $("#gst_div1").hide();
    <?php } ?>
    $("#is_gst1").change(function() {
    if(this.checked) {
       $("#gst_div1").hide();
    }
  else
    {
        $("#gst_div1").show();

      
    }
});
    $("#terms").on("change",function(){
        var invoice_date = $("#invoice_date").val();
        
        var term_text=$("#terms option:selected").text();
        term_text = parseInt(term_text.replace("days",""));
        
        var date = new Date(invoice_date.split("-").reverse().join("-"));
        //alert(date);return false;
        date.setDate(date.getDate() + term_text);
       // alert(date);return false;
        var month = date.getMonth()+1;
        var day = date.getDate();

        var output = (day<10 ? '0' : '') + day+'-'+(month<10 ? '0' : '') + month + '-' + date.getFullYear();
                $('#due_date').val(output);
                $('#bill_due_date_add_edit').val(output);
       
    });
    $('#u_addButton2').on('click', function() {
        var number = $('.AddItem1 tr').length;
        var item = number + 1;
        $('.AddItem1').append(`
                    <tr>
                    <td style="min-width:130px">
                            <label>` + item + `<label>
                        </td>
                        <td style="min-width:500px">
                            <textarea name="u_description[]" class="description" id="u_description${++$('.AddItem1 tr').length}" placeholder="Description" style="width:500px"></textarea>
                        </td>
                        <td style="min-width:200px">
                            <input type="number" min="0"  id="u_cost${++$('.AddItem1 tr').length}"  class="cost form-control calculate" name="u_cost[]" id="u_cost_`+item+`" placeholder="Cost" onkeyup="u_calculation(${++$('.AddItem1 tr').length})">
                        </td>
                        <td style="min-width:200px">
                             <select class="packing_dropdown form-control select22" name="u_type_id[]" id="u_type_id_`+item+`" onchange="get_type('`+item+`');">
                                <option value="">Select Type</option>
                                <option value="add">Addition</option>
                                <option value="subtraction">Subtraction</option>

                            </select>
                        </td>
                        
                        <td style="min-width:200px">
                            <input type="text" name="u_amount[]" id="u_amount`+item+`"  placeholder="Total Amount" class="amount calculate form-control" onkeyup="u_calculation(${++$('.AddItem1 tr').length})">
                        </td>
                        
                        <td>
                            <button type="button" name="clear" id="clear" class="btn btn-danger remove-input-field"><i class="ti-trash"></i></button>
                        </td>
                    </tr>
                `);

    });

});

$("#commonModalSubmitButton").unbind().click(function(e){
    e.preventDefault();
        let project_product_details = [];
        $('#u_vendor_items_table1 > tr').each(function(e) {
            let description = $(this).find('.description').val();
            let cost = $(this).find('.cost').val();
            let amount = $(this).find('.amount').val();
            
         
            if (description != '' && cost != '' && amount != '') {
         
                let arr = {
                    description: description,
                    cost: cost,
                    amount: amount,
                }

                project_product_details.push(arr);
            }else {
                noty({
                    text: 'Please Enter At least one detail',
                    layout: 'bottomLeft',
                    type: 'warning',
                    timeout: '3000',
                    progressBar: false,
                    closeWith: ['click', 'button', 'backdrop'],
                });
            }
        });
      
        let url = "{{ urlResource('/invoices/' . $invoice->invoice_id.'/update') }}";
      
        let form = $('#commonModalForm')[0];
        let data = new FormData(form);
        data.append('project_product_details', JSON.stringify(project_product_details));
        data.append("_token", "{{ csrf_token() }}")
        $.ajax({
            type: 'post',
            url: url,
            dataType: 'json',
            data: data,
            processData: false,
            contentType: false,
            success: function(payload) {
                console.log(payload);
                if (payload.notification.type == 'success') {
                    noty({
                        text: payload.notification.value,
                        layout: 'bottomLeft',
                        type: 'success',
                        timeout: '3000',
                        progressBar: false,
                        closeWith: ['click', 'button', 'backdrop'],
                    });

                    window.location.reload()
                }

            },
            error: function(error) {
                console.log(error)
                if (error.responseJSON.notification.type == 'error') {
                    noty({
                        text: error.responseJSON.notification.value,
                        layout: 'bottomLeft',
                        type: 'warning',
                        timeout: '3000',
                        progressBar: false,
                        closeWith: ['click', 'button', 'backdrop'],
                    });
                }
            }
        });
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

    $('#u_vendor_items_table1 > tr').each(function() {

        total_amount += parseFloat($(this).find('input[name="u_amount[]"]').val());

    });

    // if ($('#tax_inclusive1').prop('checked') == true) {
    //     total_tax = (parseFloat(total_amount) * tax) / 100;
    //     total = total_amount + total_tax;
    // } else {
    //     total = total_amount;
    // }

    $('#u_sub_total').val(total_amount.toFixed(2));

    $('#u_total_gst1').val(total_tax.toFixed(2));

    $('#u_total_amount1').val(total.toFixed(2));

}

function u_calculation(id) {
    var total = 0;
    var total_tax = 0;
    var final_total = 0;
    var total_amount = 0;

    var unit_price = $("#u_cost" + id).val();
    var type = $("#u_type_id_"+id+" option:selected").text();
    var cost=$("#u_cost"+id).val();
    if(type == "Select Type" || type == "Addition"){
        $("#u_amount"+id).val("+" + cost)
    }else{
        $("#u_amount"+id).val("-" + cost)
    }

    
    $('#u_vendor_items_table1 > tr').each(function() {

        total_amount += parseFloat($(this).find('input[name="u_amount[]"]').val());

       
       
    

    });

    // if($('#tax_inclusive1').prop('checked') == true){
    //     total_tax = (parseFloat(total_amount)*tax)/100;
    //     total = total_amount+total_tax;
    // }else{
    //     total = total_amount;
    // }
    //var tax = parseFloat($('#total_gst1').val());
    var tax = parseFloat($("#u_total_gst1 option:selected").text());
    if (tax > 0) {
        var final_total = total_amount + total_amount * (tax / 100);

    } else {
        var final_total = total_amount;
    }
    $('#u_sub_total').val(total_amount.toFixed(2));

    $('#u_total_gst1').val(total_tax.toFixed(2));

    $('#u_total_amount').val(final_total.toFixed(2));
}

function totalGSTAmount() {
    var total_amount = parseFloat($('#u_sub_total').val());
    var tax = parseFloat($("#u_total_gst1 option:selected").text());
    var total = total_amount + total_amount * (tax / 100);
    $('#u_total_amount').val(total);
}
jQuery("#u_project_id").change(function() {
    jQuery("#client_address").hide();
    jQuery("#attn_name").hide();
    
    jQuery.get(base_url + "/get_customer_address/" + jQuery(this).val(), function(data, status) {
        jQuery("#u_customer_address").show();
        jQuery('#u_customer_address').html(data);
    });
});
function get_type(id){
    var total = 0;
    var total_tax = 0;
    var final_total = 0;
    var total_amount = 0;
    
    var type = $("#u_type_id_"+id+" option:selected").text();
    var cost=$("#u_cost"+id).val();
    if(type == "Select Type" ||  type == "Addition"){
        $("#u_amount"+id).val("+" + cost)
    }else{
        $("#u_amount"+id).val("-" + cost)
    }

    $('#u_vendor_items_table1 > tr').each(function() {

        total_amount += parseFloat($(this).find('input[name="u_amount[]"]').val());

    });

    var tax = parseFloat($("#u_total_gst1 option:selected").text());
    if (tax > 0) {
        var final_total = total_amount + total_amount * (tax / 100);

    } else {
        var final_total = total_amount;
    }
    $('#u_sub_total').val(total_amount.toFixed(2));

    $('#u_total_gst1').val(total_tax.toFixed(2));

    $('#u_total_amount1').val(final_total.toFixed(2));
}
$("#edit_invoice").submit(function(e) {
        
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
            data: obj.serialize() + "&is_ajax=1&edit_type=invoice&form=" + action,
            cache: false,
            success: function(JSON) {
                if (JSON.error != '') {
                    toastr.error(JSON.error);
                    $('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
                    $('.save').prop('disabled', false);
                    $('.icon-spinner3').hide();
                } else {

                    toastr.success(JSON.result);


                }
            }
        });
    });
</script>