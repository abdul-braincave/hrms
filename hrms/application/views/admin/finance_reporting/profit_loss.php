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




<table>

    <tr>
        <th colspan="2" class="title" style="text-align: center;">Profit and Loss</th>
    </tr>

    <tr class="title">
        <td colspan="2">Income</td>
    </tr>

    <tr>
        <td class="indent1">400000 Product Sales</td>
        <td class="amount">65,920.13</td>
    </tr>

    <tr>
        <td class="indent1">442000 Cash Difference Gain</td>
        <td class="amount">2,213.72</td>
    </tr>

    <tr class="total">
        <td>Total Income</td>
        <td class="amount">68,133.85</td>
    </tr>

    <tr>
        <td>Cost of Sales</td>
        <td class="amount">0.00</td>
    </tr>

    <tr class="total">
        <td>Gross Profit</td>
        <td class="amount">68,133.85</td>
    </tr>


    <tr class="title">
        <td colspan="2">Expense</td>
    </tr>

    <tr>
        <td class="indent1">600000 Expenses</td>
        <td class="amount">80,961.22</td>
    </tr>

    <tr>
        <td class="indent1">606001 Electricity</td>
        <td class="amount">1,500.00</td>
    </tr>

    <tr>
        <td class="indent1">607001 Expense</td>
        <td class="amount">1,500.00</td>
    </tr>

    <tr>
        <td class="indent1">642000 Cash Difference Loss</td>
        <td class="amount">21.64</td>
    </tr>

    <tr class="total">
        <td>Total Expense</td>
        <td class="amount">83,982.86</td>
    </tr>

    <tr class="total">
        <td>Net Operating Income</td>
        <td class="amount">-15,849.01</td>
    </tr>


    <tr>
        <td>Other Income</td>
        <td class="amount">0.00</td>
    </tr>

    <tr>
        <td>Other Expense</td>
        <td class="amount">0.00</td>
    </tr>

    <tr class="total">
        <td>Net Other Income</td>
        <td class="amount">0.00</td>
    </tr>

    <tr class="total">
        <td>Net Income</td>
        <td class="amount">-15,849.01</td>
    </tr>

</table>