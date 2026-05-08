<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $invoice->bill_invoiceid }}</title>

    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 6px; }
        th { background: #f5f5f5; }
        .right { text-align: right; }
        .center { text-align: center; }
        .no-border td { border: none; }
    </style>
</head>
<body>

<h2>INVOICE</h2>

<table class="no-border">
    <tr>
        <td>
            <strong>Invoice No:</strong> {{ $invoice->bill_invoiceid }}<br>
            <strong>Date:</strong> {{ runtimeDate($invoice->bill_date) }}<br>
            <strong>Due Date:</strong> {{ runtimeDate($invoice->bill_due_date) }}
        </td>
        <td class="right">
            <strong>Status:</strong> {{ ucfirst($invoice->bill_status) }}
        </td>
    </tr>
</table>

<hr>

<h4>Bill To</h4>
<p>
    {{ $client->client_company_name ?? '' }}<br>
    {{ $client->client_email ?? '' }}<br>
    {{ $client->client_phone ?? '' }}
</p>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Product</th>
            <th>UOM</th>
            <th class="right">Rate</th>
            <th class="center">Qty</th>
            <th class="right">Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($items as $i => $item)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $item->product_name }}</td>
                <td>{{ $item->uom }}</td>
                <td class="right">₹{{ number_format($item->unit_price,2) }}</td>
                <td class="center">{{ $item->quantity }}</td>
                <td class="right">₹{{ number_format($item->total_price,2) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<table>
    <tr>
        <td class="right"><strong>Sub Total</strong></td>
        <td class="right">₹{{ number_format($invoice->bill_subtotal,2) }}</td>
    </tr>
    <tr>
        <td class="right"><strong>GST</strong></td>
        <td class="right">₹{{ number_format($invoice->bill_tax_total_amount,2) }}</td>
    </tr>
    <tr>
        <td class="right"><strong>Total</strong></td>
        <td class="right"><strong>₹{{ number_format($invoice->bill_final_amount,2) }}</strong></td>
    </tr>
</table>

</body>
</html>
