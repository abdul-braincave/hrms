<style>
  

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



<table>

    <tr>
        <th style="text-align:center;" colspan="2">Balance Sheet</th>
    </tr>
    <tr>
        <th colspan="2">Assets</th>
    </tr>

    <tr class="title">
        <td colspan="2">Current Assets</td>
    </tr>

    <tr class="title">
        <td class="indent1" colspan="2">Bank and Cash</td>
    </tr>

    <tr>
        <td class="indent2">101401 Bank</td>
        <td class="amount">4,190.93</td>
    </tr>

    <tr>
        <td class="indent2">101501 Cash Furn. Shop</td>
        <td class="amount">2,243.57</td>
    </tr>

    <tr class="total">
        <td class="indent1">Total Bank and Cash</td>
        <td class="amount">6,434.50</td>
    </tr>

    <tr class="title">
        <td class="indent1" colspan="2">Accounts Receivable</td>
    </tr>

    <tr>
        <td class="indent2">101300 Accounts Receivable (PoS)</td>
        <td class="amount">0.00</td>
    </tr>

    <tr>
        <td class="indent2">121000 Accounts Receivable</td>
        <td class="amount">67,793.44</td>
    </tr>

    <tr class="total">
        <td class="indent1">Total Accounts Receivable</td>
        <td class="amount">67,793.44</td>
    </tr>

    <tr class="title">
        <td class="indent1" colspan="2">Other Current Assets</td>
    </tr>

    <tr>
        <td class="indent2">101402 Bank Suspense Account</td>
        <td class="amount">-299.45</td>
    </tr>

    <tr>
        <td class="indent2">101403 Outstanding Receipts</td>
        <td class="amount">62.30</td>
    </tr>

    <tr>
        <td class="indent2">131000 Tax Paid</td>
        <td class="amount">12,000.00</td>
    </tr>

    <tr class="total">
        <td class="indent1">Total Other Current Assets</td>
        <td class="amount">11,762.85</td>
    </tr>

    <tr class="total">
        <td>Total Current Assets</td>
        <td class="amount">85,990.79</td>
    </tr>

    <tr>
        <td>Fixed Assets</td>
        <td class="amount">0.00</td>
    </tr>

    <tr>
        <td>Other Assets</td>
        <td class="amount">0.00</td>
    </tr>

    <tr class="total">
        <td>Total Assets</td>
        <td class="amount">85,990.79</td>
    </tr>


    <tr>
        <th colspan="2">Liabilities & Equity</th>
    </tr>

    <tr class="title">
        <td colspan="2">Liabilities</td>
    </tr>

    <tr class="title">
        <td class="indent1" colspan="2">Current Liabilities</td>
    </tr>

    <tr class="title">
        <td class="indent2" colspan="2">Accounts Payable</td>
    </tr>

    <tr>
        <td class="indent2">211000 Accounts Payable</td>
        <td class="amount">93,856.04</td>
    </tr>

    <tr class="total">
        <td class="indent2">Total Accounts Payable</td>
        <td class="amount">93,725.00</td>
    </tr>

    <tr>
        <td class="indent2">Credit Cards</td>
        <td class="amount">0.00</td>
    </tr>

    <tr class="title">
        <td class="indent2" colspan="2">Other Current Liabilities</td>
    </tr>

    <tr>
        <td class="indent2">201000 Current Liabilities</td>
        <td class="amount">190.00</td>
    </tr>

    <tr>
        <td class="indent2">251000 Tax Received</td>
        <td class="amount">6,310.85</td>
    </tr>

    <tr>
        <td class="indent2">608001 Salary</td>
        <td class="amount">1,500.00</td>
    </tr>

    <tr class="total">
        <td class="indent2">Total Other Current Liabilities</td>
        <td class="amount">8,000.85</td>
    </tr>

    <tr class="total">
        <td class="indent1">Total Current Liabilities</td>
        <td class="amount">101,725.85</td>
    </tr>

    <tr>
        <td class="indent1">Long-term Liabilities</td>
        <td class="amount">0.00</td>
    </tr>

    <tr class="total">
        <td>Total Liabilities</td>
        <td class="amount">101,725.85</td>
    </tr>


    <tr class="title">
        <td colspan="2">Equity</td>
    </tr>

    <tr class="title">
        <td class="indent1" colspan="2">Unallocated Earnings</td>
    </tr>

    <tr>
        <td class="indent2">Current Year Unallocated Earnings</td>
        <td class="amount">-15,735.06</td>
    </tr>

    <tr>
        <td class="indent2">Previous Years Unallocated Earnings</td>
        <td class="amount">0.00</td>
    </tr>

    <tr class="total">
        <td class="indent1">Total Unallocated Earnings</td>
        <td class="amount">-15,735.06</td>
    </tr>

    <tr class="title">
        <td class="indent1" colspan="2">Retained Earnings</td>
    </tr>

    <tr>
        <td class="indent2">Current Year Retained Earnings</td>
        <td class="amount">0.00</td>
    </tr>

    <tr>
        <td class="indent2">Previous Years Retained Earnings</td>
        <td class="amount">0.00</td>
    </tr>

    <tr class="total">
        <td class="indent1">Total Retained Earnings</td>
        <td class="amount">0.00</td>
    </tr>

    <tr class="total">
        <td>Total Equity</td>
        <td class="amount">-15,735.06</td>
    </tr>

    <tr class="total">
        <td>Total Liabilities & Equity</td>
        <td class="amount">85,990.79</td>
    </tr>

</table>