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
            <h5 style="font-size: 16px"><strong>{{ $quotation->saleorder_no }}</strong></h5>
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
