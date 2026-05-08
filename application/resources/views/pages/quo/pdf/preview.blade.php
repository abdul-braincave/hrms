{{-- <div class="row">
    <div class="col-md-12 p-t-30">
        <div id="bill-form-container">
            <div class="card card-body invoice-wrapper box-shadow" id="invoice-wrapper">

                <div class="row">
                    <div class="col-lg-3">
                        @if (!empty($company->logo))
                            <div class="invoice-logo">
                                <img width="200" src="{{ asset('hrms/uploads/company/' . $company->logo) }}"
                                    alt="Invoice logo" class="img-fluid">

                            </div>
                        @else
                            <div class="invoice-logo"><strong>{{ $company->name ?? 'Company' }}</strong></div>
                        @endif
                    </div>

                    <div class="col-lg-3">
                        <div class="invoice-from">
                            <ul class="list-unstyled text-left">
                                @if (!empty($company->name))
                                    <li>
                                        <p class="mb-0">
                                            {{ $company->name }}<br>
                                            {!! nl2br(e($company->address_1 ?? '')) !!}
                                            @if (!empty($company->city))
                                                <br>{{ $company->city }}
                                            @endif
                                            @if (!empty($company->state))
                                                <br>{{ $company->state }}
                                            @endif
                                            @if (!empty($company->zipcode))
                                                <br>{{ $company->zipcode }}
                                            @endif
                                        </p>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </div>

                    <div class="col-lg-6">

                    </div>
                </div>

                <hr style="margin: 5px 0;">

                <div class="row">
                    <div class="col-12 ">
                        <div class="table-responsive invoice-table-wrapper clear-both">
                            <div class="row mb-2">
                                <div class="col-lg-6">
                                    <div class="invoice-to mt-2">
                                        <h4 style="font-weight:600; color:#000;" class="bg-blue">
                                            Date of Quotation:
                                            <span>{{ $quotation->q_date ?? '' }}</span>
                                        </h4>

                                        <div class="quotation-box">
                                            @if (!empty($billingAddresses) && $billingAddresses->count())
                                                @php $b = $billingAddresses->first(); @endphp
                                                <div><strong>Name</strong>
                                                    <div>{{ $b->name }}</div>
                                                </div>
                                                @if (!empty($b->email))
                                                    <div><strong>Email</strong>
                                                        <div>{{ $b->email }}</div>
                                                    </div>
                                                @endif
                                                @if (!empty($b->phone))
                                                    <div><strong>Phone</strong>
                                                        <div>{{ $b->phone }}</div>
                                                    </div>
                                                @endif
                                                @if (!empty($b->address))
                                                    <div><strong>Address</strong>
                                                        <div>{!! nl2br(e($b->address)) !!}</div>
                                                    </div>
                                                @endif
                                            @else

                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="invoice-to mt-2">
                                        <h4 style="font-weight:600; color:#000;" class="bg-blue quotation-no">
                                            Quotation No: <span
                                                id="qt_no">{{ $quotation->quotation_no ?? '' }}</span>
                                        </h4>

                                        <div class="quotation-box">
                                            @if (!empty($quotation->project_name))
                                                <div><strong>Project</strong>
                                                    <div>{{ $quotation->project_name }}</div>
                                                </div>
                                            @endif
                                            @if (!empty($quotation->pic_name))
                                                <div><strong>PIC</strong>
                                                    <div>{{ $quotation->pic_name }} @if (!empty($quotation->pic_email))
                                                            ({{ $quotation->pic_email }})
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif
                                            @if (!empty($quotation->pay_term))
                                                <div><strong>Payment Term</strong>
                                                    <div>{{ $quotation->pay_term }}</div>
                                                </div>
                                            @endif
                                            @if (!empty($quotation->ship_term))
                                                <div><strong>Shipping Term</strong>
                                                    <div>{{ $quotation->ship_term }}</div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <table class="table table-hover invoice-table ">
                                <thead>
                                    <tr class="bg-blue">
                                        <th>S/N</th>
                                        <th>Items</th>
                                        <th>Description</th>
                                        <th>Qty</th>
                                        <th>UoM</th>
                                        <th>Unit</th>
                                        @if ($show_gst)
                                            <th>GST</th>
                                        @endif
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($items as $i => $it)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>{{ $it->product_name }}</td>
                                            <td>
                                                @if (!empty($it->product_description))
                                                    {{ $it->product_description }}
                                                @endif
                                            </td>
                                            <td>{{ $it->quantity }}</td>
                                            <td>{{ $it->uom }}</td>
                                            <td>₹{{ number_format($it->unit_price, 2) }}</td>
                                            @if ($show_gst)
                                                <td>{{ $quotation->gst ?? '' }}</td>
                                            @endif
                                            <td>₹{{ number_format($it->total_price, 2) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ $show_gst ? 8 : 7 }}" class="text-center">No items</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>


                    <div class="col-12">
                        <div class="pull-right mt-2 text-right">
                            <table class="invoice-total-table">
                                <tbody>
                                    <tr>
                                        <td>Subtotal</td>
                                        <td>₹{{ number_format($subtotal, 2) }}</td>
                                    </tr>
                                    @if ($show_gst)
                                        <tr>
                                            <td>GST</td>
                                            <td>₹{{ number_format($gst_value, 2) }}</td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <td><strong>Grand Total</strong></td>
                                        <td><strong>₹{{ number_format($subtotal + ($show_gst ? $gst_value : 0), 2) }}</strong>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="col-12 mt-3">
                        <h5>Task Statuses</h5>
                        <ul>
                            @foreach ($statuses as $s)
                                <li>{{ $s }}</li>
                            @endforeach
                        </ul>
                    </div>


                    @if (!empty($quotation->term_condition_description))
                        <div class="col-12 mt-3">
                            <h5>Terms & Conditions</h5>
                            <div>{!! nl2br(e($quotation->term_condition_description)) !!}</div>
                        </div>
                    @endif

                    @if (!empty($quotation->q_notes))
                        <div class="col-12 mt-3">
                            <h5>Notes</h5>
                            <div>{!! nl2br(e($quotation->q_notes)) !!}</div>
                        </div>
                    @endif

                    <div class="col-12 mt-4">
                        <h4 class="text-dark" style="font-weight:500">Your Faithfully</h4>
                        <p>__________________________</p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div> --}}
<div style="width: 190mm; min-height: 220mm; margin: 0 0px; background: white; padding: 0;">

    <style>
        * {
            box-sizing: border-box !important;
        }

        html,
        body {
            margin: 0 !important;
            padding: 0 !important;
            background: white !important;
            width: 100% !important;
        }

        /* Remove all bootstrap influence */
        .container,
        .row,
        .col-md-12,
        .col-12 {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
        }

        .page {
            width: 100%;
            height: 1111px;
            padding: 0px 40px;
            position: relative;
            box-sizing: border-box;
        }

        .header-container {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
        }

        .header-img {
            width: 120px;
            height: auto;
            right: 10px
        }

        .header-date {
            font-weight: bold;
            margin-top: 5px;
            font-size: 14px;
            text-align: right;
        }

        .text-section {
            margin-top: 60px;
            line-height: 1.6;
        }

        .subject-line {
            font-weight: bold;
            margin: 15px 0;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 15px;
        }

        table th,
        table td {
            border: 1px solid #000;
            padding: 6px;
            vertical-align: top;
        }

        table th {
            font-weight: bold;
            text-transform: uppercase;
        }

        .total-row td {
            font-weight: bold;
        }

        .signature {
            margin-top: 40px;
            font-weight: bold;
            page-break-inside: avoid !important;
        }


        .footer-page {
            position: fixed;
            bottom: 20px;
            right: 40px;
            font-size: 12px;
            text-align: right;
        }

        .header-container {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            margin: 0%;

        }

        .header-img {
            width: 120px;
            height: auto;
            margin-left: 83%;
        }

        .header-date {
            font-weight: bold;
            margin-top: 5px;
            font-size: 14px;
            text-align: right;

        }
    </style>

    <div class="page">

        <div class="header-container">
            @if (!empty($company->logo))
                <img src="{{ asset('hrms/uploads/company/' . $company->logo) }}" alt="Invoice logo" class="header-img">
            @endif
            <div class="header-date">
                Date: {{ $quotation->q_date }}
            </div>
        </div>


        <div class="text-section">
            <h5><strong>{{ $quotation->quotation_no }}</strong></h5>

            @if (!empty($billingAddresses) && $billingAddresses->count())
                @php $b = $billingAddresses->firstWhere('default_b', 1); @endphp
                <p><strong>To<br>
                        {{ $b->address }}<br>
                        {{ $b->city . ',' . $b->state . ',' . $b->pincode }}</strong></p>
            @else
            @endif
            <p class="subject-line">
                Sub.: {{ $quotation->q_title }}
            </p>

            <p>
                Dear Sir,<br><br>
                We thank you for your valued enquiry for above plant. Based on your requirement, please
                find enclosed our commercial proposal for subject job complying your requirement.

            </p>
        </div>

        <table>
            <tr>
                <th width="40%">{{ $company->name }}</th>
                <th width="30%">Client:</th>
                <th width="30%">Name of Work:</th>
            </tr>
            <tr>
                <td>{{ $company->address_1 }} <br>
                    {{ $company->city . ',' . $company->state . '-' . $company->zipcode }}
                </td>

                <td>
                    {{ $b->address }}<br>
                </td>

                <td>{{ $quotation->q_title }}</td>
            </tr>
        </table>

        <table>
            <tr>
                <th width="7%">SL.</th>
                <th width="53%">Description</th>
                <th width="10%">UOM</th>
                <th width="10%">QTY</th>
                <th width="10%">Rate</th>
                <th width="10%">Amount</th>
            </tr>
            @forelse($items as $i => $it)
                <tr>

                    <td>{{ $i + 1 }}</td>

                    <td>
                        @if (!empty($it->product_description))
                            {{ $it->product_description }}
                        @else
                            {{ $it->product_name }}
                        @endif
                    </td>
                    <td>{{ $it->uom }}</td>

                    <td>{{ $it->quantity }}</td>

                    <td>₹{{ number_format($it->unit_price, 2) }}</td>

                    <td>₹{{ number_format($it->unit_price * $it->quantity, 2) }}</td>

                </tr>

            @empty
                <tr>
                    <td colspan="{{ $show_gst ? 8 : 7 }}" class="text-center">No items</td>
                </tr>
            @endforelse
            <tr class="total-row">
                <td colspan="5" style="text-align:right;">Total Value:-</td>
                <td>₹{{ number_format($quotation->subtotal_amount, 2) }}</td>
            </tr>
        </table>

        <p style="margin-top:25px;">
            We hope above proposal is in line with your requirement. Should you require any further
            information / clarification please feel free to contact us.

        </p>
        <p style="margin-top:5px;">
            Looking forward for your valued order.
        </p>
        <p style="margin-top:5px;">
            Thanking You and Assuring Our Best Services Always.
        </p>
        <div class="signature">
            For Upasana Associate<br><br><br>
            Mr. Sudhir Prasad<br>
            Director
        </div>

        <div class="footer-page">
            Page 1 of 3
        </div>

    </div>
    <div class="page">

        <div class="header-container">
            <img src="{{ asset('hrms/uploads/company/' . $company->logo) }}" class="header-img">
            <div class="header-date">Date: {{ $quotation->q_date }}</div>
        </div>

        <div style="font-size: 16px;">
            {!! $quotation->q_notes !!}
        </div>



        <div class="footer-page">Page 2 of 3</div>
    </div>
    <div class="page">

        <div class="header-container">
            <img src="{{ asset('hrms/uploads/company/' . $company->logo) }}" class="header-img">
            <div class="header-date">Date: {{ $quotation->q_date }}</div>
        </div>
        <div style="font-size: 16px;">
            {!! $quotation->scoop !!}
        </div>
        <div style="font-size: 16px;">
            {!! $quotation->term_condition !!}
        </div>
        <div style="font-size: 16px;">
            {!! $quotation->paras !!}
        </div>
        <p style="margin-top:5px ">We hope, above provided offer and information shall suit your requirement, please
            feel free to
            call on in you have any doubt and query.</p>
        <p>

            Thanking you and assuring our best services,<br>
            With Warm Regards,
        </p>
        <div class="signature" style="font-size: 16px;">
            For Upasana Associate<br><br><br>
            Mr. Sudhir Prasad<br>
            Director
        </div>
        <div class="footer-page">Page 3 of 3</div>
    </div>
</div>
