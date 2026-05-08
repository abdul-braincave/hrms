
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid black;
            padding: 6px;
        }
        .header-container td{
            border: none;
        }

        th {
            text-align: left;
        }

        .amount {
            text-align: right;
        }


        .indent1 {
            padding-left: 20px;
        }

        .indent2 {
            padding-left: 40px;
        }

        .total {
            font-weight: bold;
        }

        .title {
            font-weight: bold;
        }
    </style>

<style>
	.header-container {
		width: 100%;
		border-bottom: 2px solid #000;
		padding-bottom: 8px;
		margin-bottom: 10px;
	}

	.header-table {
		width: 100%;
	}

	.logo {
		width: 80px;
	}

	.company-name {
		font-size: 16px;
		font-weight: bold;
	}

	.company-details {
		font-size: 11px;
		line-height: 1.5;
	}
</style>

<div class="header-container">
	<table class="header-table" cellpadding="0">
		<tr>
			<!-- Logo -->
			<td width="15%">
				<img src="<?php echo base_url('uploads/company/logo.png'); ?>" class="logo">
			</td>

			<!-- Company Details -->
			<td width="85%">
				<div class="company-name">
					AKRIVIS Engineering & Construction Private Limited.
				</div>

				<div class="company-details">
					Mani Casadona, East Tower, 3rd Floor, Office – 3E5S, Plot No. IIF/04, Action Area – IIF,<br>
					New Town, Kolkata - 700156<br>
					Phone : +6583157649 | Email : info@akrivisengineering.com
				</div>
			</td>
		</tr>
	</table>
</div>

    <!-- <table>

        <tr>
            <th colspan="2" class="title">Assets</th>
        </tr>

        <tr>
            <th>Account</th>
            <th class="balance">Balance</th>
        </tr>

        <tr class="title">
            <td colspan="2">Current Assets</td>
        </tr>

        <tr class="title">
            <td class="indent1" colspan="2">Bank and Cash</td>
        </tr>

        <tr>
            <td class="indent2">101401 Bank</td>
            <td class="balance">4,190.93</td>
        </tr>

        <tr>
            <td class="indent2">101501 Cash Furn. Shop</td>
            <td class="balance">2,243.57</td>
        </tr>

        <tr class="total">
            <td class="indent1">Total Bank and Cash</td>
            <td class="balance">6,434.50</td>
        </tr>


        <tr class="title">
            <td class="indent1" colspan="2">Accounts Receivable</td>
        </tr>

        <tr>
            <td class="indent2">101300 Accounts Receivable (PoS)</td>
            <td class="balance">0.00</td>
        </tr>

        <tr>
            <td class="indent2">121000 Accounts Receivable</td>
            <td class="balance">67,793.44</td>
        </tr>

        <tr class="total">
            <td class="indent1">Total Accounts Receivable</td>
            <td class="balance">67,793.44</td>
        </tr>


        <tr class="title">
            <td class="indent1" colspan="2">Other Current Assets</td>
        </tr>

        <tr>
            <td class="indent2">101402 Bank Suspense Account</td>
            <td class="balance">-299.45</td>
        </tr>

        <tr>
            <td class="indent2">101403 Outstanding Receipts</td>
            <td class="balance">62.30</td>
        </tr>

        <tr>
            <td class="indent2">131000 Tax Paid</td>
            <td class="balance">12,000.00</td>
        </tr>

        <tr class="total">
            <td class="indent1">Total Other Current Assets</td>
            <td class="balance">11,762.85</td>
        </tr>

        <tr class="total">
            <td>Total Current Assets</td>
            <td class="balance">85,990.79</td>
        </tr>

        <tr class="title">
            <td>Fixed Assets</td>
            <td class="balance">0.00</td>
        </tr>

    </table> -->

    <table>

        <tr>
            <th colspan="2" class="title" style="text-align: center;">Cash Flow Statement</th>
        </tr>

        <tr class="title">
            <td colspan="2">Cash and cash equivalents, beginning of period</td>
        </tr>

        <tr>
            <td class="indent1">101401 Bank</td>
            <td class="amount">1,150.00</td>
        </tr>

        <tr class="total">
            <td>Total Cash and cash equivalents, beginning of period</td>
            <td class="amount">1,150.00</td>
        </tr>


        <tr class="title">
            <td colspan="2">Net increase in cash and cash equivalents</td>
        </tr>

        <tr class="title">
            <td colspan="2">Cash flows from operating activities</td>
        </tr>

        <tr class="title">
            <td class="indent1" colspan="2">Advance Payments received from customers</td>
        </tr>

        <tr>
            <td class="indent2">121000 Accounts Receivable</td>
            <td class="amount">2,500.00</td>
        </tr>

        <tr class="total">
            <td class="indent1">Total Advance Payments received from customers</td>
            <td class="amount">2,500.00</td>
        </tr>


        <tr class="title">
            <td class="indent1" colspan="2">Cash received from operating activities</td>
        </tr>

        <tr>
            <td class="indent2">400000 Product Sales</td>
            <td class="amount">1,275.00</td>
        </tr>

        <tr class="total">
            <td class="indent1">Total Cash received from operating activities</td>
            <td class="amount">1,275.00</td>
        </tr>


        <tr>
            <td class="indent1">Advance payments made to suppliers</td>
            <td class="amount">0.00</td>
        </tr>

        <tr>
            <td class="indent1">Cash paid for operating activities</td>
            <td class="amount">0.00</td>
        </tr>


        <tr class="title">
            <td colspan="2">Cash flows from investing & extraordinary activities</td>
        </tr>

        <tr>
            <td class="indent1">Cash in</td>
            <td class="amount">0.00</td>
        </tr>

        <tr>
            <td class="indent1">Cash out</td>
            <td class="amount">0.00</td>
        </tr>


        <tr class="title">
            <td colspan="2">Cash flows from financing activities</td>
        </tr>

        <tr>
            <td class="indent1">Cash in</td>
            <td class="amount">0.00</td>
        </tr>

        <tr>
            <td class="indent1">Cash out</td>
            <td class="amount">0.00</td>
        </tr>


        <tr class="title">
            <td colspan="2">Cash flows from unclassified activities</td>
        </tr>

        <tr>
            <td class="indent1">Cash in</td>
            <td class="amount">0.00</td>
        </tr>

        <tr class="title">
            <td class="indent1" colspan="2">Cash out</td>
        </tr>

        <tr>
            <td class="indent2">101402 Bank Suspense Account</td>
            <td class="amount">-850.00</td>
        </tr>

        <tr class="total">
            <td class="indent1">Total Cash out</td>
            <td class="amount">-850.00</td>
        </tr>


        <tr class="title">
            <td colspan="2">Cash and cash equivalents, closing balance</td>
        </tr>

        <tr>
            <td class="indent1">101401 Bank</td>
            <td class="amount">4,075.00</td>
        </tr>

        <tr class="total">
            <td>Total Cash and cash equivalents, closing balance</td>
            <td class="amount">4,075.00</td>
        </tr>

    </table>

</body>

</html>