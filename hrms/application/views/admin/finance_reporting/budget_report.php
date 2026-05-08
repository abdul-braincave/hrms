
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #ffffff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #dcdcdc;
            padding: 4px;
            font-size: 10px;
        }

        th {
            background: #f3f4f7;
            font-weight: 600;
            text-align: center;
        }

        .left {
            text-align: left;
        }

        .amount {
            text-align: right;
        }

        .group-title {
            background: #fafafa;
            font-weight: bold;
        }

        .tree {
            /* padding-left: 20px; */
        }

        .icon {
            font-weight: bold;
            /* margin-right: 6px; */
        }

        .total {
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

        <thead>

            <tr>
                <th colspan="15" style="text-align: center;">Budget Report</th>
            </tr>
            <tr>
                <th rowspan="3" class="left"> </th>
                <th colspan="9">Total</th>
                <th colspan="3"></th>
            </tr>

            <tr>
                <th colspan="3">Budget Optimistic 2026</th>
                <th colspan="3">Budget Pessimistic 2026</th>
                <th colspan="3">Budget 2026: Home Construction</th>
                <th colspan="3"></th>
            </tr>

            <tr>
                <th>Budget</th>
                <th>Committed</th>
                <th>Achieved</th>

                <th>Budget</th>
                <th>Committed</th>
                <th>Achieved</th>

                <th>Budget</th>
                <th>Committed</th>
                <th>Achieved</th>

                <th>Budget</th>
                <th>Committed</th>
                <th>Achieved</th>
            </tr>

        </thead>

        <tbody>

            <tr class="total">
                <td class="left">Total</td>

                <td class="amount">14,000.00</td>
                <td class="amount">10,000.00</td>
                <td class="amount">0.00</td>

                <td class="amount">18,000.00</td>
                <td class="amount">10,000.00</td>
                <td class="amount">0.00</td>

                <td class="amount">11,000.00</td>
                <td class="amount">337.50</td>
                <td class="amount">337.50</td>

                <td class="amount">43,000.00</td>
                <td class="amount">20,337.50</td>
                <td class="amount">337.50</td>
            </tr>

            <tr>
                <td class="left tree">Active account</td>

                <td class="amount">2,000.00</td>
                <td class="amount">10,000.00</td>
                <td class="amount">0.00</td>

                <td class="amount">3,000.00</td>
                <td class="amount">10,000.00</td>
                <td class="amount">0.00</td>

                <td></td>
                <td></td>
                <td></td>

                <td class="amount">5,000.00</td>
                <td class="amount">20,000.00</td>
                <td class="amount">0.00</td>
            </tr>

            <tr>
                <td class="left tree">Camp to Camp - Azure Interior</td>

                <td class="amount">8,000.00</td>
                <td class="amount">0.00</td>
                <td class="amount">0.00</td>

                <td class="amount">10,000.00</td>
                <td class="amount">0.00</td>
                <td class="amount">0.00</td>

                <td></td>
                <td></td>
                <td></td>

                <td class="amount">18,000.00</td>
                <td class="amount">0.00</td>
                <td class="amount">0.00</td>
            </tr>

            <tr>
                <td class="left tree">Home Construction</td>

                <td></td>
                <td></td>
                <td></td>

                <td></td>
                <td></td>
                <td></td>

                <td class="amount">2,000.00</td>
                <td class="amount">0.00</td>
                <td class="amount">0.00</td>

                <td class="amount">2,000.00</td>
                <td class="amount">0.00</td>
                <td class="amount">0.00</td>
            </tr>

            <tr>
                <td class="left tree">Lumber Inc - Lumber Inc</td>

                <td class="amount">4,000.00</td>
                <td class="amount">0.00</td>
                <td class="amount">0.00</td>

                <td class="amount">5,000.00</td>
                <td class="amount">0.00</td>
                <td class="amount">0.00</td>

                <td></td>
                <td></td>
                <td></td>

                <td class="amount">9,000.00</td>
                <td class="amount">0.00</td>
                <td class="amount">0.00</td>
            </tr>

            <tr>
                <td class="left tree">Renovations</td>

                <td></td>
                <td></td>
                <td></td>

                <td></td>
                <td></td>
                <td></td>

                <td class="amount">9,000.00</td>
                <td class="amount">337.50</td>
                <td class="amount">337.50</td>

                <td class="amount">9,000.00</td>
                <td class="amount">337.50</td>
                <td class="amount">337.50</td>
            </tr>

        </tbody>

    </table>

