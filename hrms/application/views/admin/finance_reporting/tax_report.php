
    <meta charset="UTF-8">
    <title>GSTR-1 Report</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
            /* background:#e6e6e6; */
        }

        .container {
            width: 100%;
            /* margin:20px auto; */
            border: 2px solid #2f4f4f;
            /* background:#c9d6df; */
        }

        /* header */
        .topbar {
            /* background:#2f6f63; */
            /* color:#fff; */
            display: flex;
            justify-content: space-between;
            padding: 5px 10px;
            font-weight: bold;
            font-size: 10px;
        }

        /* section title */
        .section-title {
            /* background:#5c7f8f; */
            /* color:#fff; */
            padding: 5px 10px;
            font-weight: bold;
            border-top: 1px solid #333;
            border-bottom: 1px solid #333;
        }

        /* content area */
        .sub-section {
            padding: 10px;
        }

        /* tables */

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            /* background:#d8e3ea; */
        }

        /* header cells */

        th {
            /* background:#b7c7d1; */
            border: 1px solid #555;
            padding: 5px;
            text-align: center;
            font-size: 10px;
        }

        /* table cells */

        td {
            border: 1px solid #555;
            padding: 5px;
            /* text-align: right; */
            font-size: 10px;
            word-wrap: break-word;
        }
        .header-container td{
            border: none;
        }

        /* left aligned column */

        td.left {
            text-align: left;
        }

        /* column widths */

        .col-no {
            width: 4%;
        }

        .col-part {
            width: 26%;
        }

        .col-count {
            width: 10%;
        }

        .col-taxable {
            width: 12%;
        }

        .col-igst {
            width: 14%;
        }

        .col-cgst {
            width: 14%;
        }

        .col-sgst {
            width: 14%;
        }

        .col-cess {
            width: 10%;
        }

        .col-tax {
            width: 12%;
        }

        .col-invoice {
            width: 14%;
        }

        /* summary table */

        .summary-table td {
            border: none;
            padding: 4px;
        }

        .summary-table td.value {
            text-align: right;
        }

        /* footer note */

        .footer-note {
            font-size: 10px;
            /* color:#0033cc; */
            padding: 8px;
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
    <div class="container">
        <h2 style="text-align: center;">GST Tax Report</h2>
        <div class="topbar">
            <div>GSTR-1</div>
            <div>National Enterprises</div>
            <div>1-Nov-2017 to 30-Nov-2017</div>
        </div>

        <div class="section-title">
            Returns Summary
        </div>

        <div class="sub-section">

            <table class="summary-table">

                <tr>
                    <td class="left">Total number of vouchers for the period</td>
                    <td class="value">51</td>
                </tr>

                <tr>
                    <td class="left">Included in returns</td>
                    <td class="value">44</td>
                </tr>

                <tr>
                    <td class="left">Included in HSN/SAC Summary</td>
                    <td class="value">38</td>
                </tr>

                <tr>
                    <td class="left">Incomplete HSN/SAC information (to be provided)</td>
                    <td class="value">4</td>
                </tr>

                <tr>
                    <td class="left">Not relevant for returns</td>
                    <td class="value">4</td>
                </tr>

                <tr>
                    <td class="left">Incomplete/Mismatch in information (to be resolved)</td>
                    <td class="value">4</td>
                </tr>

            </table>

            <br>

            <table>

                <tr>
                    <th class="col-no">No.</th>
                    <th class="col-part">Particulars</th>
                    <th class="col-count">Voucher Count</th>
                    <th class="col-taxable">Taxable Value</th>
                    <th class="col-igst">Integrated Tax Amount</th>
                    <th class="col-cgst">Central Tax Amount</th>
                    <th class="col-sgst">State Tax Amount</th>
                    <th class="col-cess">Cess Amount</th>
                    <th class="col-tax">Tax Amount</th>
                    <th class="col-invoice">Invoice Amount</th>
                </tr>

                <tr>
                    <td>1</td>
                    <td class="left">B2B Invoices - 4A, 4B, 4C, 6B, 6C</td>
                    <td>20</td>
                    <td>17,09,159.78</td>
                    <td>95,771.01</td>
                    <td>1,06,273.86</td>
                    <td>1,06,273.86</td>
                    <td>9,744.11</td>
                    <td>3,18,062.84</td>
                    <td>19,79,722.30</td>
                </tr>

                <tr>
                    <td>2</td>
                    <td class="left">B2C (Large) Invoices - 5A, 5B</td>
                    <td>2</td>
                    <td>6,00,000.00</td>
                    <td>1,08,000.00</td>
                    <td>-</td>
                    <td>-</td>
                    <td>-</td>
                    <td>1,08,000.00</td>
                    <td>7,08,000.00</td>
                </tr>

                <tr>
                    <td>3</td>
                    <td class="left">B2C (Small) Invoices - 7</td>
                    <td>4</td>
                    <td>3,97,500.00</td>
                    <td>18,000.00</td>
                    <td>26,775.00</td>
                    <td>26,775.00</td>
                    <td>-</td>
                    <td>71,550.00</td>
                    <td>4,69,050.00</td>
                </tr>

                <tr>
                    <td>4</td>
                    <td class="left">Credit/Debit Notes (Registered) - 9B</td>
                    <td>3</td>
                    <td>(3,57,250.00)</td>
                    <td>(58,500.00)</td>
                    <td>(2,902.50)</td>
                    <td>(2,902.50)</td>
                    <td>-</td>
                    <td>(64,305.00)</td>
                    <td>(4,21,555.00)</td>
                </tr>

                <tr>
                    <td>5</td>
                    <td class="left">Credit/Debit Notes (Unregistered) - 9B</td>
                    <td>1</td>
                    <td>(3,000.00)</td>
                    <td>(540.00)</td>
                    <td>-</td>
                    <td>-</td>
                    <td>-</td>
                    <td>(540.00)</td>
                    <td>(3,540.00)</td>
                </tr>

                <tr>
                    <td>6</td>
                    <td class="left">Exports Invoices - 6A</td>
                    <td>3</td>
                    <td>3,82,000.00</td>
                    <td>-</td>
                    <td>-</td>
                    <td>-</td>
                    <td>-</td>
                    <td>-</td>
                    <td>3,82,000.00</td>
                </tr>

                <tr>
                    <td>7</td>
                    <td class="left">Tax Liability (Advance received) - 11A</td>
                    <td>1</td>
                    <td>2,50,000.00</td>
                    <td>-</td>
                    <td>13,500.00</td>
                    <td>13,500.00</td>
                    <td>-</td>
                    <td>27,000.00</td>
                    <td>2,77,000.00</td>
                </tr>

                <tr>
                    <td>8</td>
                    <td class="left">Adjustment of Advances - 11B</td>
                    <td>1</td>
                    <td>(45,000.00)</td>
                    <td>-</td>
                    <td>(6,300.00)</td>
                    <td>(6,300.00)</td>
                    <td>-</td>
                    <td>(12,600.00)</td>
                    <td>(57,600.00)</td>
                </tr>

                <tr>
                    <td>9</td>
                    <td class="left">Nil Rated Invoices - 8A, 8B, 8C, 8D</td>
                    <td>9</td>
                    <td>13,76,475.00</td>
                    <td>-</td>
                    <td>-</td>
                    <td>-</td>
                    <td>-</td>
                    <td>-</td>
                    <td>13,76,475.00</td>
                </tr>

                <tr>
                    <th></th>
                    <th class="left">Total</th>
                    <th>44</th>
                    <th>42,09,884.78</th>
                    <th>1,79,831.01</th>
                    <th>1,37,346.36</th>
                    <th>1,37,346.36</th>
                    <th>9,744.11</th>
                    <th>4,64,267.84</th>
                    <th>46,76,652.30</th>
                </tr>

            </table>

        </div>

        <div class="section-title">HSN/SAC Summary - 12</div>
        <div class="section-title">Document Summary - 13</div>
        <div class="section-title">Advance Receipts</div>

        <div class="sub-section">

            <table class="summary-table">

                <tr>
                    <td class="left">Amount unadjusted against supplies</td>
                    <td class="value">3,61,000.00</td>
                </tr>

                <tr>
                    <td class="left">Sales against advance from previous periods</td>
                    <td class="value">2,87,160.00</td>
                </tr>

            </table>

        </div>

        <div class="footer-note">
            Note: Voucher count and values are not provided for HSN/SAC Summary and Document Summary. Drill down for details.
        </div>

    </div>

