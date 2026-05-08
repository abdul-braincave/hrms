<style type="text/css">
    body {
        margin: 10px auto;
        background: #eee;

    }

    .invoice-brand-img {
        margin: 0;
        padding: 0;
        list-style-type: none;
    }

    .invoice-brand-img li {
        display: inline-block;
    }

    .bg-blue {
        background-color: #00b0f0;
    }

    .quotation-box {
        border: 2px solid #333;
    }

    .quotation-list-details {
        margin: 0;
        padding: 0;
        list-style-type: none;
    }

    .quotation-list-name {
        margin: 0;
        padding: 0;
        list-style-type: none;
        padding-left: 10px;
        height: 150px;
    }

    .quotation-box p {
        margin: 0;
        padding: 0;
    }
</style>
@php
    use Illuminate\Support\Facades\DB;
    $pro = DB::table('product')->get();
    $p_item = DB::table('product_line_item')
        ->where('quotation_id', $bill->bill_estimateid)
        ->get();

@endphp

<div class="col-12">
    <div class="table-responsive  invoice-table-wrapper {{ config('css.bill_mode') }} clear-both">
        <table class="table table-hover invoice-table {{ config('css.bill_mode') }}">
            <thead>
                <div class="row mb-2">
                    <div class="col-lg-6">
                        <div class="invoice-to mt-2">
                            <h4 style="font-weight:600; color:#000;" class="bg-blue" style="padding: 5px;">Date of
                                Quotation: <span>{{ runtimeDate($bill->bill_date) }}</span>
                            </h4>
                            <div class="quotation-box">
                                <div class="row">
                                    <div class="col-lg-3">
                                        <div class="quotation-border">
                                            <ul class="quotation-list-name bg-blue">
                                                <li style="font-weight:600; color:#000;">Name</li>

                                            </ul>
                                        </div>

                                    </div>
                                    <div class="col-lg-9">
                                        <ul class="quotation-list-details">

                                            <select name="" id="addressDefault" style="display: none"
                                                class="form-control">
                                                @foreach ($d_add as $d)
                                                    <option value="<?= $d->id ?>"><?= $d->p_i ?></option>
                                                @endforeach
                                            </select>
                                            <li id="cccc">{{ $bill->pic_name }} <p>
                                                    {{ $bill->client_company_name ?? '' }}


                                                </p>
                                            </li>
                                            <br />
                                            <span id="p_address_d"> {{ $bill->site_address }}</span>
                                        </ul>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <div class="quotation-border">
                                            <ul class="quotation-list-name bg-blue" style="height: auto;">
                                                <li style="font-weight:600; color:#000;">Email:</li>

                                            </ul>
                                        </div>

                                    </div>
                                    <div class="col-lg-9">
                                        <ul class="quotation-list-details">
                                            <li>
                                                <p id="p_email_d">{{ $bill->pic_email }}</p>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <div class="quotation-border">
                                            <ul class="quotation-list-name bg-blue" style="height: auto;">
                                                <li style="font-weight:600; color:#000;">Phone:</li>

                                            </ul>
                                        </div>
                                    </div>
                                    <!-- <div class="col-lg-9">
                                                <ul class="quotation-list-details">
                                                    <li>
                                                        <p>{{ $bill->pic_phone }}</p>
                                                    </li>
                                                </ul>
                                            </div>
                                    </div> -->

                                    <!-- <div class="row"> -->

                                    <div class="col-lg-9">
                                        <ul class="quotation-list-details">
                                            <li>
                                                <p id="p_phone_d">{{ $bill->client_phone }}</p>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="p_email" id="p_ee" value="{{ $bill->pic_email }}">
                    <input type="hidden" name="p_contact" id="p_ce" value="{{ $bill->client_phone }}">
                    <input type="hidden" name="p_address" id="p_ae" value="{{ $bill->site_address }}">
                    <input type="hidden" name="p_name" id="p_ne" value="{{ $bill->pic_name }}">
                    <div class="col-lg-6">
                        <div class="invoice-to mt-2">
                            <h4 style="font-weight:600; color:#000;" class="bg-blue quotation-no" style="padding: 5px;">
                                Quotation No: <span id="qt_no">
                                    {{ $bill->est_quotation_no }}/R{{ $bill->rev_no }}</span>
                            </h4>
                            <div class="quotation-box">
                                <div class="row">
                                    <div class="col-lg-3">
                                        <div class="quotation-border">
                                            <ul class="quotation-list-name bg-blue">
                                                <li style="font-weight:600; color:#000;">Name</li>

                                            </ul>
                                        </div>

                                    </div>
                                    <div class="col-lg-9">
                                        <ul class="quotation-list-details">
                                            <li>
                                                <p>{{$bill->trading_name}}</p>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <div class="quotation-border">
                                            <ul class="quotation-list-name bg-blue" style="height: auto;">
                                                <li style="font-weight:600; color:#000;">Email: </li>

                                            </ul>
                                        </div>

                                    </div>
                                    <div class="col-lg-9">
                                        <ul class="quotation-list-details">
                                            <li>
                                                <p>{{$bill->email}}</p>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <div class="quotation-border">
                                            <ul class="quotation-list-name bg-blue" style="height: auto;">
                                                <li style="font-weight:600; color:#000;">Phone:</li>

                                            </ul>
                                        </div>

                                    </div>
                                    <div class="col-lg-9">
                                        <ul class="quotation-list-details">
                                            <li>
                                                <p>{{$bill->contact_number}}</p>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                @if (config('visibility.bill_mode') == 'editing')
                    <textarea class="form-control form-control-sm" rows="3" name="subb" id="exclutiony">sub Quotation for Gas line Testing for N2 Main And Lateral Li <hr>
Dear Sir/Madam<p>This is a <em>very</em> important message.</p>

We Have pleasure in submitting </textarea>
                @else
                    <h6 class="pt-2">{!! clean($bill->subb) !!}</h6>
                @endif
                <tr class="bg-blue">
                    <!--action-->
                    @if (config('visibility.bill_mode') == 'editing')
                        <th class="text-left x-action bill_col_action"></th>
                    @endif
                    <!--SR No-->
                    <th style="font-weight:600; color:#000;" class="per1  x-quantity bill_col_quantity">S/N</th>
                    <!--description-->
                    <th style="font-weight:600; color:#000;"
                        class="per20  text-center x-description bill_col_description">
                        {{ 'Items' }}</th>
                    <th style="font-weight:600; color:#000;"
                        class="per20  text-center x-description bill_col_description">
                        {{ cleanLang(__('lang.description')) }}</th>
                    <!--quantity-->
                    <th style="font-weight:600; color:#000;" class="per70 text-center  x-quantity bill_col_quantity">
                        {{ cleanLang(__('lang.qty')) }}</th>
                    <!--unit price-->
                    <th style="font-weight:600; color:#000;" class="per5 text-center  x-unit bill_col_unit">
                        {{ cleanLang(__('lang.unit')) }}</th>
                    <!--rate-->
                    <th style="font-weight:600; color:#000;" class="per5 text-center  x-rate bill_col_rate">
                        {{ cleanLang(__('lang.rate')) }}</th>
                    <!--tax-->
                    <th style="font-weight:600; color:#000;"
                        class="per25 text-center text-left x-tax bill_col_tax {{ runtimeVisibility('invoice-column-inline-tax', $bill->bill_tax_type) }}">
                        {{ cleanLang(__('lang.tax')) }}</th>
                    <!--total-->
                    <th style="font-weight:600; color:#000;" class="per25 text-center  x-total bill_col_total"
                        id="bill_col_total">{{ cleanLang(__('lang.total')) }}</th>
                </tr>
                <tr style="background-color: #fde9d9;" class="d-none">
                    <th colspan="6" class="text-left">N2 Main and Normal line - Present Test and Certify Leak</th>

                </tr>
            </thead>
            @if (config('visibility.bill_mode') == 'editing')
                <tbody id="billing-items-container">
                    @foreach ($lineitems as $lineitem)
                        <!--plain line-->
                        @if ($lineitem->lineitem_type == 'plain')
                            @include('pages.bill.components.elements.line-plain')
                        @endif
                        <!--time line-->
                        @if ($lineitem->lineitem_type == 'time')
                            @include('pages.bill.components.elements.line-time')
                        @endif
                        @if ($lineitem->lineitem_type == 'product')
                            @include('pages.bill.components.elements.line-product')
                        @endif
                    @endforeach

                </tbody>
            @else
                <tbody id="billing-items-container">
                    @include('pages.bill.components.elements.lineitems')




                </tbody>
            @endif
        </table>
    </div>
</div>

<script>
    $("body").on("click", ".babag", function() {

        let key = $("#baba_id").val();
        $("#baba_id").val(key + 1);
    })
    $(".babagd").on("click", function() {
        let key = $("#baba_id").val();
        $("#baba_id").val(key - 1);

    })
    $("#cccc").on("click", function() {

        $("#cccc").hide();
        $("#addressDefault").show();
    })
    $("#addressDefault").on("change", function() {
        let id = $(this).val();
        $.ajax({
            url: "{{ route('defaoutdataget') }}",
            type: "get",
            data: {
                id
            },
            dataType: "json",
            success: function(res) {
                $("#p_phone_d").text(res.p_contact)
                $("#p_ce").val(res.p_contact)
                $("#p_ee").val(res.p_email)
                $("#p_ne").val(res.p_i)
                $("#p_ae").val(res.street)
                $("#p_email_d").text(res.p_email)
                $("#p_address_d").text(res.street)
            }
        })
    })
</script>
<script>
    $("body").on("change", '.product_bame_select', function() {

        var selectedOption = $(this).find('option:selected');
        var productid = selectedOption.data('id');

        const $tr = $(this).closest('tr');

        $.ajax({
            url: "{{ route('getproductbyid') }}",
            data: {
                id: productid
            },
            type: "get",
            dataType: "json",
            success: function(res) {

                $tr.find(".product_description").val(res.description)

            }
        })
    })
    // $("body").on("input", ".p_qty", function() {
    //     let $t = $(this).closest('tr');


    //     $t.find(".p_total").val($t.find(".p_qty").val() * $t.find(".p_rate").val())
    // })
    // $("body").on("input", ".p_rate", function() {
    //     let $t = $(this).closest('tr');

    //     $t.find(".p_total").val($t.find(".p_qty").val() * $t.find(".p_rate").val())
    // })
</script>
