<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">


    <title>Invoice</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://netdna.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            align-items: center;
        }

        .content {
            width: 50% !important;
        }

        .invoice {
            width: 100%;
            /* height: 100%; */
            /* margin: 80px auto; */
        }

        .invoice-header {
            text-align: center;
            padding: 10px 0px 0px 5px;
            margin-bottom: 20px;

            border-bottom: 2px solid #1B60A5;
        }

        .logo img {
            width: 150px;
        }

        .images {
            display: flex;
            justify-content: space-between;
            gap: 6px;

        }

        .image {
            width: 40px;
            height: 40px;
            object-fit: contain;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #000;
        }

        th,
        td {
            text-align: center;
            border: 1px solid #000;
        }

        th {
            font-size: 12px;
        }

        .main-table th,
        .main-table td {
            border: 2px solid #000;
        }

        .main-table tfoot td {
            padding: 10px;
            border-left: none;
            border-right: none;
        }

        .sender-receiver {
            display: flex;
            padding-left: 3px;
            padding-right: 3px;
            margin-bottom: 1rem;
        }

        address {
            font-style: normal;
        }

        .signature-block {
            width: 30%;
            margin-left: auto;
        }
    </style>
</head>

<body>
    <div class="invoice">
        <div class="invoice-header">
            <table style="border:none;">
                <tr>
                    <td style="border:none; text-align:left;">
                        <!-- Logo -->
                        <div class="logo" style="text-align: left;">
                            <!-- Add your logo image here -->
                            <?php $query = $this->db->select('invoice_logo')->get('xin_system_setting')->result(); ?>
                            <img width="200" src="data:image/jpeg;base64,<?php echo $image_base64 ?>" alt="Invoice logo" class="img-fluid">
                            <div style="margin-left: 1rem;">
                                <p style="margin-bottom: 0; font-size: 12px;"><?= $settings[0]->company_name ?></p>
                                <p style="margin: 0; font-size: 12px;">Co / GST Reg No: 201715225W</p>
                            </div>
                        </div>
                    </td>
                    <td style="border:none; text-align:left;">
                        <!-- Images -->
                        <div class="images">
                            <img src="data:image/jpeg;base64,<?php echo $logoUrl; ?>" class="image" alt="">
                            <img src="data:image/jpeg;base64,<?php echo $logoUrl2; ?>" class="image" alt="">
                            <img src="data:image/jpeg;base64,<?php echo $logoUrl3; ?>" class="image" alt="">
                            <img src="data:image/jpeg;base64,<?php echo $logoUrl4; ?>" class="image" alt="">
                        </div>
                    </td>
                    <td style="border:none; text-align:left;">
                        <!-- Table -->
                        <div>
                            <h2 style="color: #1c5fa4;">TAX INVOICE</h2>
                            <div>
                                <p style="margin: 0; font-size: 12px;"><strong>DATE:</strong> <?= $invoice_date ?></p>
                                <p style="font-size: 12px;"><strong>INVOICE:</strong> <?= $invoice_no ?></p>

                            </div>
                        </div>
                    </td>
                </tr>
            </table>
        

        </div>

        <?php $query = $this->db->where('client_id', $client_id)->where('d_address', 1)->get('billing_addresses')->result() ?>
        <div class="sender-receiver">
            <table style="border:none;">
                <tr>
                    <td style="border:none; text-align:left;">
                        <address style="width: 67%;">
                            <strong style="color: #25C3F2;">To:</strong><br>
                            <?php echo ($client_company_name) ?? $f_name ?><br>
                            <?php if (!empty($query)) { ?>
                                <?php echo $query[0]->state ?><br>
                                <?php echo $query[0]->city ?><br>
                                <?php echo $query[0]->street ?><br>
                                <?php echo $query[0]->p_unit ?><br>
                                <?php echo $query[0]->country . " " . $query[0]->zipcode ?><br>
                                Attn : <?php echo $query[0]->p_i . " / " . $query[0]->p_contact ?>
                            <?php } ?>
                        </address>
                    </td>
                    <td style="border:none; text-align:left;">
                        <address>
                            <strong style="color: #25C3F2;">Deliver To:</strong><br>
                            Picotech Solutions Pte Ltd<br>
                            6 Yishun Industrial Street 1<br>
                            North View Bizhub<br>
                            Singapore 768090
                        </address>
                    </td>
                </tr>
            </table>


        </div>
        <table class="main-table" style="text-align: center; width: 100%; margin-bottom: 1rem;">
            <thead>
                <tr>
                    <th>REQUIESTER</th>
                    <th>SHIP VA</th>
                    <th>SHIP DATE</th>
                    <th>TERMS</th>
                    <th>DO NO</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td> <?php echo ($client_company_name) ?? $f_name ?></td>
                    <td>-</td>
                    <td>-</td>
                    <td><?php echo  $terms ?></td>
                    <td><?php echo $m_do_no ?></td>
                </tr>

            </tbody>
        </table>
        <table class="main-table" style="border: 2px; text-align: center;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>DESCRIPTION</th>
                    <th>QUANTITY</th>
                    <th>UNIT PRICE $</th>
                    <th>LIVE TOTAL</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 0;
                $sum = array();
                foreach ($lineitems as $item) {
                    $sum[] = $item->lineitem_total;
                    $total = array_sum($sum);
                    $i++; ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td style="text-align: left;"><?= $item->lineitem_description ?></td>
                        <td><?= $item->lineitem_quantity ?></td>
                        <td>
                            <div style="display: flex; justify-content: space-between;">
                                <span>$</span>
                                <span><?= $item->lineitem_rate ?></span>
                            </div>
                        </td>
                        <td>
                            <div style="display: flex; justify-content: space-between;">
                                <span>$</span>
                                <span>
                                    <?= ($item->lineitem_quantity * $item->lineitem_rate) ?></span>
                            </div>

                        </td>
                    </tr>
                <?php } ?>

                <tr>
                    <td></td>
                    <td style="text-align: center;">Your Order No: <?php echo $m_order_no ?></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            </tbody>
        </table>
        <div class="total" style="margin-top: 1rem;">
            <table style="border: none;">
                <tr>
                    <td style="text-align: right; width:88%; border: 0; padding: 5px 5px 0px 0; font-size: 12px;">SUBTOTAL</td>
                    <td style="border: 2px solid #000; border-bottom-color: gainsboro; padding:5px 5px 0 5px; font-size: 12px;">
                        <div style=" display: flex; justify-content: space-between;">
                            <span>$</span>
                            <span><?php echo $sub_total1 ?></span>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td style="text-align: right; width:88%; border: 0; padding: 5px 5px 0px 0; font-size: 12px;"><a href="#">GST (<?php echo $gst ?>%)</a>
                    </td>
                    <td style="border: 2px solid #000; border-bottom-color: gainsboro; padding:5px 5px 0 5px; font-size: 12px;">
                        <div style="display: flex; justify-content: space-between;">
                            <span>$</span>
                            <span><?php echo $gst_value ?></span>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td style="text-align: right; width:88%; border: 0; padding: 5px 5px 5px 0; font-size: 12px;">TOTAL</td>
                    <td style="border: 2px solid #000; padding:5px 5px 5px 5px; font-size: 12px;">
                        <div style="display: flex; justify-content: space-between;">
                            <span>$</span>
                            <span><?php echo $total1 ?></span>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
        <div class="remark" style="padding: 0.5rem;">
            <strong>
                Terms & Condition
            </strong>
            <?php echo $cterm ?>
        </div>
        <div class="footer1" style="text-align: center; margin-top: 3rem;">
            <strong>6 YiShun Industrial Street 1 #05-19 North View Bizhub Singapore 768090</strong>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-1.10.2.min.js"></script>
    <script src="https://netdna.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

</body>

</html>