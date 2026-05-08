<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">

    <style>
        body {
            font-family: DejaVu Sans, Calibri, sans-serif;
            font-size: 11px;
            color: #000;
        }

        /* MAIN DOCUMENT TABLE */
        .main-table {
            width: 100%;
            border-collapse: collapse;
        }

        .main-table td,
        .main-table th {
            border: 1px solid #000;
            padding: 6px;
            font-size: 10px;
        }

        /* HEADER */
        .company-title {
            font-size: 15px;
            font-weight: bold;
            text-align: center;
        }

        .company-details {
            font-size: 9px;
            text-align: center;
            line-height: 1.4;
        }

        /* TITLE */
        .document-title {
            font-size: 13px;
            font-weight: bold;
            text-align: center;
        }

        /* LABEL */
        .label {
            font-weight: bold;
        }

        /* TABLE HEADERS */
        .table-header {
            background: #f2f2f2;
            font-weight: bold;
            text-align: center;
        }

        /* TEXT ALIGN */
        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        /* SIGNATURE BOX */
        .signature-box {
            height: 70px;
            vertical-align: bottom;
            text-align: center;
        }

        .signature-title {
            border-top: 1px solid #000;
            padding-top: 5px;
            font-weight: bold;
        }
    </style>

</head>

<body>

    <table class="main-table">

        <!-- COMPANY HEADER -->
        <tr>
            <td colspan="6">

                <div class="company-title">
                    AKRIVIS ENGINEERING & CONSTRUCTION PVT LTD
                </div>

                <div class="company-details">
                    Corporate Office: Mani Casadona,<br>
                    East Tower, 3rd Floor, Office -3ES5,<br>
                    Plot No – 11F/04 Action Area – II/F,<br>
                    New Town, Kolkata – 700156, West Bengal, India<br>
                    GSTIN NO 19AAVCA8476A1Z6
                </div>

            </td>
        </tr>

        <!-- TITLE -->
        <tr>
            <td colspan="6" class="document-title">
                Purchase Requisition Format
            </td>
        </tr>


        <!-- ORGANIZATION -->
        <tr>
            <td class="label">Organization</td>
            <td colspan="2"></td>

            <td class="label">Document No</td>
            <td colspan="2"></td>
        </tr>

        <tr>
            <td class="label">Department</td>
            <td colspan="2"></td>

            <td class="label">Revision</td>
            <td colspan="2"></td>
        </tr>

        <tr>
            <td class="label">Section</td>
            <td colspan="2"></td>

            <td class="label">Sheet</td>
            <td colspan="2"></td>
        </tr>


        <!-- REQUEST INFO -->
        <tr>
            <td class="label">Date of Request</td>
            <td colspan="5"></td>
        </tr>

        <tr>
            <td class="label">Requested By</td>
            <td colspan="5"></td>
        </tr>

        <tr>
            <td class="label">Cost Center</td>
            <td colspan="5"></td>
        </tr>

        <tr>
            <td class="label">Vendor Name</td>
            <td colspan="5"></td>
        </tr>


        <!-- DETAILS TITLE -->
        <tr>
            <td colspan="6" class="text-center label">
                Details
            </td>
        </tr>


        <!-- TABLE HEADER -->
        <tr class="table-header">
            <td width="10%">SL NO</td>
            <td width="35%">Material Name</td>
            <td width="10%">Qty</td>
            <td width="15%">UOM</td>
            <td width="15%">Unit Price</td>
            <td width="15%">Total Price</td>
        </tr>


        <!-- EMPTY ITEM ROWS -->
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>

        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>

        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>

        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>

        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>

        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>


        <!-- SPACE -->
        <tr>
            <td colspan="6" style="height:20px;"></td>
        </tr>


        <!-- SIGNATURE ROW -->
        <tr>

            <td colspan="3" class="signature-box">

                <div class="signature-title">Requested By</div>

            </td>

            <td colspan="3" class="signature-box">

                <div class="signature-title">Approved By</div>

            </td>

        </tr>


        <!-- DATE ROW -->
        <tr>

            <td colspan="3" class="text-center">
                <b>Date</b>
            </td>

            <td colspan="3" class="text-center">
                <b>Date</b>
            </td>

        </tr>


    </table>

</body>

</html>