<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Tax Invoice</title>
    {{-- <title>Invoice Print Preview</title> --}}

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        .main-table {
            width: 100%;
            border-collapse: collapse;
            border: 2px solid #000;
        }

        .main-table td,
        .main-table th {
            border: 1px solid #000;
            padding: 6px;
            vertical-align: top;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .bold {
            font-weight: bold;
        }

        .small {
            font-size: 11px;
        }

        .section-title {
            font-weight: bold;
            background: #f5f5f5;
        }

        .tax-table {
            width: 100%;
            border-collapse: collapse;
        }

        .tax-table td,
        .tax-table th {
            border: 1px solid #000;
            padding: 5px;
            text-align: center;
        }

        .no-border {
            border: none !important;
        }

        .signature-box {
            height: 80px;
        }

        .header-img {
            width: 80px;
            height: auto;
            margin-left: 0%;
        }

        .address {
            display: flex;
            flex-direction: row;

        }
    </style>
</head>

<body onload="window.print();">

    <table class="main-table">

        <!-- ================= TOP HEADER ================= -->

        <tr>
            <td width="35%" class="bold center" rowspan="2">NAME & ADDRESS OF SUPPLIER:</td>
            <td width="35%" class="center bold" rowspan="2">TAX INVOICE<br>
                <!-- <span class="small">(ISSUED UNDER RULE 46 OF CGST/OGST RULES 2017)</span> -->
            </td>
            <td width="30%" colspan="2">
                <div class="right bold small">(ORIGINAL FOR RECIPIENT)</div>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <div><span class="bold">INVOICE NO:</span> {{ $invoice->invoice_id }}</div>
            </td>
        </tr>

        <tr>
            <td rowspan="2">
                <div class="address">
                    <img src="{{ asset('hrms/uploads/company/' . $company->logo) }}" class="header-img">
                    <div style="padding-left: 10px;">
                        <b>{{ $company->name ?? 'VEDANTA LIMITED' }}</b>
                        AT- {{ $company->address_1 ?? 'JHARSUGUDA - 768201' }}<br>
                        DIST- JHARSUGUDA - 768203 (ODISHA)<br>
                        Email id - upasanaassociate@gmail.com<br>
                        Phone no- 9668026026<br><br>

                    </div>
                </div>

            </td>

            <td rowspan="2">
                <div>
                    (ISSUED UNDER RULE 46 OF CGST/OGST RULES 2017) <br>
                    PAN - EYQPS9657P <br>
                    STATECODE - 21 <br>
                    GSTIN - 21EYQPS9657P1Z4
                </div>
            </td>
            <td style="height: 20px;" colspan="2">
                <div><span class="bold">INVOICE DATE:</span> {{ $invoice->invoice_date }}</div>
            </td>
        </tr>
        <tr>
            <td colspan="2"></td>
        </tr>

        <!-- ================= RECIPIENT / CONSIGNEE ================= -->

        <tr>
            <td class="section-title">DETAILS OF RECIPIENT (BILLED TO)</td>
            <td class="section-title">DETAILS OF CONSIGNEE (SHIPPED TO):</td>
            <td>
                <div><strong>PO No.</strong></div>
            </td>
            <td>
                <div><strong>7600119017</strong> </div>
            </td>
        </tr>


        <tr>
            <td rowspan="5">
                KEC International Ltd.<br>
                C/o Bharat Aluminum Company Ltd., B 401-402,<br>
                Anandam Apartment,Sharda Vihar Road, Korba,<br>
                495677, India,22-Chhattisgarh<br><br>
                STATE CODE : 22<br>
                GSTIN : 22AACCK5599H1ZC<br>
                PAN No. AACCK5599H
            </td>

            <td rowspan="5">
                KEC International Ltd.<br>
                C/o Bharat Aluminum Company Ltd., B 401-402,<br>
                Anandam Apartment,Sharda Vihar Road, Korba,<br>
                495677, India,22-Chhattisgarh
            </td>

            <td><strong>ORDER DATE:</strong></td>
            <td><b>07-05-24</b></td>
        </tr>
        <tr>
            <td><strong>DATE OF ISSUE :</strong></td>
            <td><b>06.02.2026</b></td>
        </tr>

        <tr>
            <td><strong>Vendor Code</strong></td>
            <td><b>1010042908</b></td>
        </tr>

        <tr>
            <td><strong>ORDER DATE:</strong></td>
            <td><b>07-05-24</b></td>
        </tr>

        <tr>
            <td><strong>UDYAM REG. NO.</strong></td>
            <td><b>UDYAM-OD-14-0004291</b></td>
        </tr>


        <!-- ================= SERVICE TABLE ================= -->

        <tr>
            <td colspan="4" style="padding:0;">

                <table class="tax-table" style="width:100%; border-collapse:collapse; font-size:12px;">

                    <!-- HEADER ROW 1 -->
                    <tr class="bold center">
                        <th rowspan="3" style="width:35%;">SERVICE DESCRIPTION</th>
                        <th rowspan="3" style="width:10%;">HSN CODE</th>
                        <th rowspan="3" style="width:15%;">UOM</th>
                        <th rowspan="3" style="width:10%;">TAXABLE VALUE<br>(Rs.)</th>

                        <th colspan="2">CGST</th>
                        <th colspan="2">SGST</th>
                        <th colspan="2">IGST</th>
                    </tr>

                    <!-- HEADER ROW 2 -->
                    <tr class="bold center">
                        <th>RATE</th>
                        <th>AMOUNT</th>

                        <th>RATE</th>
                        <th>AMOUNT</th>

                        <th>RATE</th>
                        <th>AMOUNT</th>
                    </tr>

                    <!-- HEADER ROW 3 -->
                    <tr class="bold center">
                        <th>%</th>
                        <th>INR</th>

                        <th>%</th>
                        <th>INR</th>

                        <th>%</th>
                        <th>INR</th>
                    </tr>

                    <!-- DATA ROW -->
                    <tr>
                        <td>Piping Fab and Erection Work</td>
                        <td class="center">995413</td>
                        <td class="center">As per ABSTRACT Sheet</td>
                        <td class="right">645,016.50</td>

                        <td class="center">-</td>
                        <td class="center">-</td>

                        <td class="center">-</td>
                        <td class="center">-</td>

                        <td class="center">18%</td>
                        <td class="right">116,103.00</td>
                    </tr>

                    <!-- EMPTY ROWS (LIKE IMAGE) -->
                    <tr>
                        <td>&nbsp;</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>

                    <!-- TOTAL ROW -->
                    <tr class="bold">
                        <td class="right">TOTAL</td>
                        <td></td>
                        <td></td>
                        <td class="right">645,016.50</td>

                        <td></td>
                        <td class="center">-</td>

                        <td></td>
                        <td class="center">-</td>

                        <td></td>
                        <td class="right">116,103.00</td>
                    </tr>

                </table>

            </td>
        </tr>

        <!-- ================= TOTALS ================= -->

        <!-- <tr>
            <td colspan="3">
                <strong>Total Invoice value (In Figures)</strong> : INR 761,120.00
            </td>
        </tr>

        <tr>
            <td colspan="3">
                <strong>Total Invoice value (In words)</strong> :
                SEVEN LAKH SIXTY-ONE THOUSAND ONE HUNDRED TWENTY RUPEES ONLY
            </td>
        </tr>


        <tr>
            <td colspan="2">
                <strong>BANK DETAILS</strong><br><br>
                FIRM NAME - M/S UPASANA ASSOCIATE<br>
                ACCOUNT NO. - 529905500043<br>
                BANK NAME - ICICI BANK<br>
                IFSC CODE - ICIC0005299
            </td>

            <td class="center bold signature-box">
                For M/s. UPASANA ASSOCIATE<br><br><br>
                Authorized Signatory
            </td>
        </tr>


        <tr>
            <td colspan="3" class="small">
                CERTIFIED THAT THE PARTICULARS GIVEN ABOVE ARE TRUE AND CORRECT AND THE AMOUNT INDICATED REPRESENTS THE PRICE ACTUALLY CHARGED BY US AND THERE IS NO FLOW AS ADDITIONAL CONDITION DIRECTLY OR INDIRECTLY FROM THE BUYER. (E & O.E.)
            </td>
        </tr>

        <tr>
            <td colspan="3">
                WHETHER THE TAX IS PAYABLE ON REVERSE CHARGE BASIS:- NO
            </td>
        </tr> -->

        <table style="width:100%; border-collapse:collapse; font-size:12px; font-family:Arial, sans-serif;">

            <!-- TOTAL FIGURES -->
            <tr>
                <td style="width:35%; border:1px solid #000; padding:6px;">
                    Total Invoice value (In Figures)
                </td>
                <td style="width:35%; border:1px solid #000; padding:6px;" colspan="2">
                    <b>INR 761,120.00</b>
                </td>
                <td rowspan="6" style="width:30%; border:2px solid #000; vertical-align:top; text-align:center;">
                    <br><br>
                    <b>For M/s. UPASANA ASSOCIATE</b>
                    <br><br><br><br><br><br><br><br>
                    <b>Authorized Signatory</b>
                </td>
            </tr>

            <!-- TOTAL WORDS -->
            <tr>
                <td style="border:1px solid #000; padding:6px;">
                    Total Invoice value (In words)
                </td>
                <td colspan="2" style="border:1px solid #000; padding:6px;">
                    <b>SEVEN LAKH SIXTY-ONE THOUSAND ONE HUNDRED TWENTY RUPEES ONLY</b>
                </td>
            </tr>

            <!-- BANK DETAILS TITLE -->
            <tr>
                <td colspan="3" style="border:1px solid #000; padding:6px; text-align:center;">
                    <b>BANK DETAILS</b>
                </td>
            </tr>

            <!-- FIRM / BANK -->
            <tr>
                <td style="border:1px solid #000; padding:6px;">
                    <b>FIRM NAME -</b> M/S UPASANA ASSOCIATE
                </td>
                <td style="border:1px solid #000; padding:6px;" colspan="2">
                    <b>BANK NAME -</b> ICICI BANK
                </td>
            </tr>

            <!-- ACCOUNT / IFSC -->
            <tr>
                <td style="border:1px solid #000; padding:6px;">
                    <b>ACCOUNT NO.-</b> 529905500043
                </td>
                <td colspan="2" style="border:1px solid #000; padding:6px;">
                    <b>IFSC CODE -</b> ICIC0005299
                </td>
            </tr>

            <!-- DECLARATION -->
            <tr>
                <td colspan="3" style="border:1px solid #000; padding:8px; font-size:11px;">
                    CERTIFIED THAT THE PARTICULARS GIVEN ABOVE ARE TRUE AND CORRECT AND THE
                    AMOUNT INDICATED REPRESENTS THE PRICE ACTUALLY CHARGED BY US AND THERE
                    IS NO FLOW OR ADDITIONAL CONDITION DIRECTLY OR INDIRECTLY FROM THE BUYER.
                    (E.&O.E.)
                </td>
            </tr>

            <!-- REVERSE CHARGE -->
            <tr>
                <td colspan="3" style="border:1px solid #000; padding:8px;">
                    WHETHER THE TAX IS PAYABLE ON REVERSE CHARGE BASIS:- NO
                </td>
                <td style="border:2px solid #000;"></td>
            </tr>

        </table>

    </table>

    <br><br><br><br><br><br>

    <table class="main-table">

        <!-- ================= TOP HEADER ================= -->

        <tr>
            <td width="35%" class="bold center" rowspan="2">NAME & ADDRESS OF SUPPLIER:</td>
            <td width="35%" class="center bold" rowspan="2">TAX INVOICE<br>
                <!-- <span class="small">(ISSUED UNDER RULE 46 OF CGST/OGST RULES 2017)</span> -->
            </td>
            <td width="30%" colspan="2">
                <div class="right bold small">(DUPLICATE FOR SUPPLIER)</div>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <div><span class="bold">INVOICE NO:</span> {{ $invoice->invoice_id }}</div>
            </td>
        </tr>

        <tr>
            <td rowspan="2">
                <div class="address">
                    <img src="{{ asset('hrms/uploads/company/' . $company->logo) }}" class="header-img">
                    <div style="padding-left: 10px;">
                        <b>{{ $company->name ?? 'VEDANTA LIMITED' }}</b>
                        AT- {{ $company->address_1 ?? 'JHARSUGUDA - 768201' }}<br>
                        DIST- JHARSUGUDA - 768203 (ODISHA)<br>
                        Email id - upasanaassociate@gmail.com<br>
                        Phone no- 9668026026<br><br>

                    </div>
                </div>

            </td>

            <td rowspan="2">
                <div>
                    (ISSUED UNDER RULE 46 OF CGST/OGST RULES 2017) <br>
                    PAN - EYQPS9657P <br>
                    STATECODE - 21 <br>
                    GSTIN - 21EYQPS9657P1Z4
                </div>
            </td>
            <td style="height: 20px;" colspan="2">
                <div><span class="bold">INVOICE DATE:</span> {{ $invoice->invoice_date }}</div>
            </td>
        </tr>
        <tr>
            <td colspan="2"></td>
        </tr>

        <!-- ================= RECIPIENT / CONSIGNEE ================= -->

        <tr>
            <td class="section-title">DETAILS OF RECIPIENT (BILLED TO)</td>
            <td class="section-title">DETAILS OF CONSIGNEE (SHIPPED TO):</td>
            <td>
                <div><strong>PO No.</strong></div>
            </td>
            <td>
                <div><strong>7600119017</strong> </div>
            </td>
        </tr>


        <tr>
            <td rowspan="5">
                KEC International Ltd.<br>
                C/o Bharat Aluminum Company Ltd., B 401-402,<br>
                Anandam Apartment,Sharda Vihar Road, Korba,<br>
                495677, India,22-Chhattisgarh<br><br>
                STATE CODE : 22<br>
                GSTIN : 22AACCK5599H1ZC<br>
                PAN No. AACCK5599H
            </td>

            <td rowspan="5">
                KEC International Ltd.<br>
                C/o Bharat Aluminum Company Ltd., B 401-402,<br>
                Anandam Apartment,Sharda Vihar Road, Korba,<br>
                495677, India,22-Chhattisgarh
            </td>

            <td><strong>ORDER DATE:</strong></td>
            <td><b>07-05-24</b></td>
        </tr>
        <tr>
            <td><strong>DATE OF ISSUE :</strong></td>
            <td><b>06.02.2026</b></td>
        </tr>

        <tr>
            <td><strong>Vendor Code</strong></td>
            <td><b>1010042908</b></td>
        </tr>

        <tr>
            <td><strong>ORDER DATE:</strong></td>
            <td><b>07-05-24</b></td>
        </tr>

        <tr>
            <td><strong>UDYAM REG. NO.</strong></td>
            <td><b>UDYAM-OD-14-0004291</b></td>
        </tr>


        <!-- ================= SERVICE TABLE ================= -->

        <tr>
            <td colspan="4" style="padding:0;">

                <table class="tax-table" style="width:100%; border-collapse:collapse; font-size:12px;">

                    <!-- HEADER ROW 1 -->
                    <tr class="bold center">
                        <th rowspan="3" style="width:35%;">SERVICE DESCRIPTION</th>
                        <th rowspan="3" style="width:10%;">HSN CODE</th>
                        <th rowspan="3" style="width:15%;">UOM</th>
                        <th rowspan="3" style="width:10%;">TAXABLE VALUE<br>(Rs.)</th>

                        <th colspan="2">CGST</th>
                        <th colspan="2">SGST</th>
                        <th colspan="2">IGST</th>
                    </tr>

                    <!-- HEADER ROW 2 -->
                    <tr class="bold center">
                        <th>RATE</th>
                        <th>AMOUNT</th>

                        <th>RATE</th>
                        <th>AMOUNT</th>

                        <th>RATE</th>
                        <th>AMOUNT</th>
                    </tr>

                    <!-- HEADER ROW 3 -->
                    <tr class="bold center">
                        <th>%</th>
                        <th>INR</th>

                        <th>%</th>
                        <th>INR</th>

                        <th>%</th>
                        <th>INR</th>
                    </tr>

                    <!-- DATA ROW -->
                    <tr>
                        <td>Piping Fab and Erection Work</td>
                        <td class="center">995413</td>
                        <td class="center">As per ABSTRACT Sheet</td>
                        <td class="right">645,016.50</td>

                        <td class="center">-</td>
                        <td class="center">-</td>

                        <td class="center">-</td>
                        <td class="center">-</td>

                        <td class="center">18%</td>
                        <td class="right">116,103.00</td>
                    </tr>

                    <!-- EMPTY ROWS (LIKE IMAGE) -->
                    <tr>
                        <td>&nbsp;</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>

                    <!-- TOTAL ROW -->
                    <tr class="bold">
                        <td class="right">TOTAL</td>
                        <td></td>
                        <td></td>
                        <td class="right">645,016.50</td>

                        <td></td>
                        <td class="center">-</td>

                        <td></td>
                        <td class="center">-</td>

                        <td></td>
                        <td class="right">116,103.00</td>
                    </tr>

                </table>

            </td>
        </tr>

        <!-- ================= TOTALS ================= -->

        <!-- <tr>
            <td colspan="3">
                <strong>Total Invoice value (In Figures)</strong> : INR 761,120.00
            </td>
        </tr>

        <tr>
            <td colspan="3">
                <strong>Total Invoice value (In words)</strong> :
                SEVEN LAKH SIXTY-ONE THOUSAND ONE HUNDRED TWENTY RUPEES ONLY
            </td>
        </tr>


        <tr>
            <td colspan="2">
                <strong>BANK DETAILS</strong><br><br>
                FIRM NAME - M/S UPASANA ASSOCIATE<br>
                ACCOUNT NO. - 529905500043<br>
                BANK NAME - ICICI BANK<br>
                IFSC CODE - ICIC0005299
            </td>

            <td class="center bold signature-box">
                For M/s. UPASANA ASSOCIATE<br><br><br>
                Authorized Signatory
            </td>
        </tr>


        <tr>
            <td colspan="3" class="small">
                CERTIFIED THAT THE PARTICULARS GIVEN ABOVE ARE TRUE AND CORRECT AND THE AMOUNT INDICATED REPRESENTS THE PRICE ACTUALLY CHARGED BY US AND THERE IS NO FLOW AS ADDITIONAL CONDITION DIRECTLY OR INDIRECTLY FROM THE BUYER. (E & O.E.)
            </td>
        </tr>

        <tr>
            <td colspan="3">
                WHETHER THE TAX IS PAYABLE ON REVERSE CHARGE BASIS:- NO
            </td>
        </tr> -->

        <table style="width:100%; border-collapse:collapse; font-size:12px; font-family:Arial, sans-serif;">

            <!-- TOTAL FIGURES -->
            <tr>
                <td style="width:35%; border:1px solid #000; padding:6px;">
                    Total Invoice value (In Figures)
                </td>
                <td style="width:35%; border:1px solid #000; padding:6px;" colspan="2">
                    <b>INR 761,120.00</b>
                </td>
                <td rowspan="6" style="width:30%; border:2px solid #000; vertical-align:top; text-align:center;">
                    <br><br>
                    <b>For M/s. UPASANA ASSOCIATE</b>
                    <br><br><br><br><br><br><br><br>
                    <b>Authorized Signatory</b>
                </td>
            </tr>

            <!-- TOTAL WORDS -->
            <tr>
                <td style="border:1px solid #000; padding:6px;">
                    Total Invoice value (In words)
                </td>
                <td colspan="2" style="border:1px solid #000; padding:6px;">
                    <b>SEVEN LAKH SIXTY-ONE THOUSAND ONE HUNDRED TWENTY RUPEES ONLY</b>
                </td>
            </tr>

            <!-- BANK DETAILS TITLE -->
            <tr>
                <td colspan="3" style="border:1px solid #000; padding:6px; text-align:center;">
                    <b>BANK DETAILS</b>
                </td>
            </tr>

            <!-- FIRM / BANK -->
            <tr>
                <td style="border:1px solid #000; padding:6px;">
                    <b>FIRM NAME -</b> M/S UPASANA ASSOCIATE
                </td>
                <td style="border:1px solid #000; padding:6px;" colspan="2">
                    <b>BANK NAME -</b> ICICI BANK
                </td>
            </tr>

            <!-- ACCOUNT / IFSC -->
            <tr>
                <td style="border:1px solid #000; padding:6px;">
                    <b>ACCOUNT NO.-</b> 529905500043
                </td>
                <td colspan="2" style="border:1px solid #000; padding:6px;">
                    <b>IFSC CODE -</b> ICIC0005299
                </td>
            </tr>

            <!-- DECLARATION -->
            <tr>
                <td colspan="3" style="border:1px solid #000; padding:8px; font-size:11px;">
                    CERTIFIED THAT THE PARTICULARS GIVEN ABOVE ARE TRUE AND CORRECT AND THE
                    AMOUNT INDICATED REPRESENTS THE PRICE ACTUALLY CHARGED BY US AND THERE
                    IS NO FLOW OR ADDITIONAL CONDITION DIRECTLY OR INDIRECTLY FROM THE BUYER.
                    (E.&O.E.)
                </td>
            </tr>

            <!-- REVERSE CHARGE -->
            <tr>
                <td colspan="3" style="border:1px solid #000; padding:8px;">
                    WHETHER THE TAX IS PAYABLE ON REVERSE CHARGE BASIS:- NO
                </td>
                <td style="border:2px solid #000;"></td>
            </tr>

        </table>

    </table>

</body>

</html>