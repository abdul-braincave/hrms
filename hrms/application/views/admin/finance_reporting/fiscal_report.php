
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
            padding: 6px;
        }

        th {
            text-align: left;
        }

        .year {
            text-align: right;
            font-weight: bold;
        }

        .amount {
            text-align: right;
        }

        .header {
            background: #727171ff;
            color: white;
            font-weight: bold;
        }

        .section {
            background: #e9e9e9ff;
            font-weight: bold;
        }

        .indent1 {
            padding-left: 20px;
        }

        .indent2 {
            padding-left: 40px;
        }

        .total {
            font-weight: bold;
            border-top: 1px solid #000;
        }

        .double {
            border-top: 3px double #000;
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

        <tr >
            <th colspan="4" style="text-align: center;">Fiscal Report</th>
            
        </tr>
        <tr class="header">
            <th>Item</th>
            <th class="year">2010<br>$ million</th>
            <th class="year">2009<br>$ million</th>
            <th class="year">2008<br>$ million</th>
        </tr>

        <tr class="section">
            <td>Revenue</td>
            <td class="amount">185,685</td>
            <td class="amount">142,331</td>
            <td class="amount">93,088</td>
        </tr>

        <tr>
            <td>Cost of sales</td>
            <td class="amount">(173,745)</td>
            <td class="amount">(133,301)</td>
            <td class="amount">(85,646)</td>
        </tr>

        <tr class="total">
            <td>Gross profit</td>
            <td class="amount">11,940</td>
            <td class="amount">9,030</td>
            <td class="amount">7,442</td>
        </tr>

        <tr>
            <td>Expenses</td>
            <td></td>
            <td></td>
            <td></td>
        </tr>

        <tr>
            <td class="indent1">Selling and marketing expenses</td>
            <td class="amount">(623)</td>
            <td class="amount">(495)</td>
            <td class="amount">(497)</td>
        </tr>

        <tr>
            <td class="indent1">Administrative expenses</td>
            <td class="amount">(6,400)</td>
            <td class="amount">(4,901)</td>
            <td class="amount">(4,163)</td>
        </tr>

        <tr>
            <td class="indent1">Share of profits of jointly controlled entities</td>
            <td class="amount">55</td>
            <td class="amount">(2)</td>
            <td class="amount">(7)</td>
        </tr>

        <tr>
            <td class="indent1">Share of losses of associates</td>
            <td class="amount">(135)</td>
            <td class="amount">24</td>
            <td class="amount">12</td>
        </tr>

        <tr class="total">
            <td>Total Expenses</td>
            <td class="amount">(7,103)</td>
            <td class="amount">(5,374)</td>
            <td class="amount">(4,655)</td>
        </tr>

        <tr class="section">
            <td>Operating Profit</td>
            <td class="amount">4,837</td>
            <td class="amount">3,656</td>
            <td class="amount">2,787</td>
        </tr>

        <tr>
            <td>Other income</td>
            <td class="amount">309</td>
            <td class="amount">318</td>
            <td class="amount">575</td>
        </tr>

        <tr>
            <td>Other gains and losses</td>
            <td class="amount">(289)</td>
            <td class="amount">624</td>
            <td class="amount">(273)</td>
        </tr>

        <tr>
            <td>Interest income</td>
            <td class="amount">629</td>
            <td class="amount">508</td>
            <td class="amount">657</td>
        </tr>

        <tr>
            <td>Interest expenses</td>
            <td class="amount">(962)</td>
            <td class="amount">(1,049)</td>
            <td class="amount">(887)</td>
        </tr>

        <tr class="section">
            <td>Profit before tax</td>
            <td class="amount">4,524</td>
            <td class="amount">4,057</td>
            <td class="amount">2,859</td>
        </tr>

        <tr>
            <td>Income tax expense</td>
            <td class="amount">(970)</td>
            <td class="amount">(841)</td>
            <td class="amount">(651)</td>
        </tr>

        <tr class="section">
            <td>Profit for the period</td>
            <td class="amount">3,554</td>
            <td class="amount">3,216</td>
            <td class="amount">2,208</td>
        </tr>

        <tr>
            <td>Other comprehensive income</td>
            <td></td>
            <td></td>
            <td></td>
        </tr>

        <tr>
            <td class="indent1">Exchange differences on foreign operations</td>
            <td class="amount">(58)</td>
            <td class="amount">(4)</td>
            <td class="amount">9</td>
        </tr>

        <tr>
            <td class="indent1">Fair value gain/loss</td>
            <td class="amount">(116)</td>
            <td class="amount">385</td>
            <td class="amount">(860)</td>
        </tr>

        <tr class="total">
            <td>Total comprehensive income for the year</td>
            <td class="amount">3,403</td>
            <td class="amount">3,531</td>
            <td class="amount">1,357</td>
        </tr>

        <tr>
            <td>Owners of the Company</td>
            <td class="amount">3,130</td>
            <td class="amount">3,344</td>
            <td class="amount">1,245</td>
        </tr>

        <tr>
            <td>Non-controlling interests</td>
            <td class="amount">273</td>
            <td class="amount">187</td>
            <td class="amount">112</td>
        </tr>

        <tr class="double">
            <td>Earnings per share (Basic)</td>
            <td class="amount">0.15</td>
            <td class="amount">0.15</td>
            <td class="amount">0.09</td>
        </tr>

    </table>
