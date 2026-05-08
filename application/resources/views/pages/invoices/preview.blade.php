<!-- resources/views/invoices/preview.blade.php -->

<div style="width: 190mm; min-height: 220mm; margin: 0; background: white; padding: 0;">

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

        .page {
            width: 100%;
            height: 1111px;
            padding: 0px 40px;
            position: relative;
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
            margin-left: 83%;
        }

        .header-date {
            font-weight: bold;
            font-size: 14px;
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
    </style>

    <!-- PAGE 1 -->
    <div class="page">

        <div class="header-container">
            @if (!empty($company->logo))
                <img src="{{ asset('hrms/uploads/company/' . $company->logo) }}" class="header-img">
            @endif
            <div class="header-date">
                Date: {{ $invoice->invoice_date }}
            </div>
        </div>

        <div class="text-section">

            <h5><strong>{{ $invoice->invoice_no }}</strong></h5>

            @php
                $b = $billingAddresses->where('default_b', 1)->first();
            @endphp

            @if ($b)
                <p><strong>To<br>
                        {{ $b->address }}<br>
                        {{ $b->city }}, {{ $b->state }} - {{ $b->pincode }}
                    </strong></p>
            @endif

            <p class="subject-line">
                Sub.: {{ $invoice->project_id ? 'Invoice for Project #' . $invoice->project_id : 'Invoice' }}
            </p>

            <p>
                Dear Sir,<br><br>
                Please find below the details of the invoice for the work executed.
            </p>
        </div>

        <!-- MAIN TABLE -->
        <table>
            <tr>
                <th width="40%">{{ $company->name }}</th>
                <th width="30%">Client:</th>
                <th width="30%">Invoice Details:</th>
            </tr>
            <tr>
                <td>
                    {{ $company->address_1 }}<br>
                    {{ $company->city }}, {{ $company->state }} - {{ $company->zipcode }}
                </td>

                <td>
                    {{ $b->address ?? '' }}<br>
                    {{ $b->city ?? '' }}, {{ $b->state ?? '' }} - {{ $b->pincode ?? '' }}
                </td>

                <td>
                    Invoice No: {{ $invoice->invoice_no }}<br>
                    Invoice Date: {{ $invoice->invoice_date }}<br>
                    Due Date: {{ $invoice->invoice_due_date }}
                </td>
            </tr>
        </table>

        <!-- ITEMS TABLE -->
        <table>
            <tr>
                <th width="7%">SL.</th>
                <th width="53%">Description</th>
                <th width="10%">UOM</th>
                <th width="10%">QTY</th>
                <th width="10%">RATE</th>
                <th width="10%">AMOUNT</th>
            </tr>

            @foreach ($items as $i => $it)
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
                    <td>₹{{ number_format($it->row_total, 2) }}</td>
                </tr>
            @endforeach

            <tr class="total-row">
                <td colspan="5" style="text-align:right;">Total Value:-</td>
                <td>₹{{ number_format($invoice->sub_total, 2) }}</td>
            </tr>
        </table>

        <p style="margin-top:25px;">
            Kindly make the payment on or before the due date mentioned above.
        </p>

        <div class="signature">
            For {{ $company->name }}<br><br><br>
            {{ $company->director ?? 'Authorized Signatory' }}
        </div>

        <div class="footer-page">Page 1 of 2</div>
    </div>

    <!-- PAGE 2 -->
    <div class="page">
        <div class="header-container">
            <img src="{{ asset('hrms/uploads/company/' . $company->logo) }}" class="header-img">
            <div class="header-date">Date: {{ $invoice->invoice_date }}</div>
        </div>

        <div style="font-size: 16px;">
            {!! $invoice->paras !!}
        </div>

        <div class="footer-page">Page 2 of 2</div>
    </div>

</div>
