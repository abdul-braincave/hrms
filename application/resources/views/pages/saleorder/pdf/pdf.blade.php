{{-- resources/views/pages/quo/pdf/pdf.blade.php --}}
{{-- reuse preview HTML; DomPDF prefers inline styles, but simple bootstrap-like styles work --}}
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>{{ $quotation->saleorder_no ?? 'Sale Order' }}</title>
    <style>
        /* Minimal printable styles */
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #222;
        }

        .bg-blue {
            background: #f0f8ff;
            padding: 6px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 6px;
            border: 1px solid #ddd;
            vertical-align: top;
        }

        .invoice-logo img {
            max-width: 200px;
        }

        .quotation-box {
            margin-top: 8px;
        }

        .invoice-total-table {
            width: 300px;
        }
    </style>
</head>

<body>
    @include('pages.saleorder.pdf.preview') {{-- reuse preview markup; preview already contains semantic HTML --}}
</body>

</html>
