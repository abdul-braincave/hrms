<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Indent PDF - <?= $indent->indent_no ?></title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
            background: #fff;
            color: #000;
        }

        .container {
            width: 700px;
            margin: 0 auto;
            padding: 5px;
        }

        /* HEADER TABLE */
        .header-table td {
            vertical-align: top;
            padding: 5px;
        }

        .company-info img {
            max-width: 100px;
            height: auto;
            margin-bottom: 8px;
        }

        .company-info h3 {
            margin: 0;
            font-size: 16px;
        }

        .company-info p {
            margin: 2px 0;
            line-height: 1.2;
        }

        .indent-title {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .status-box {
			margin-top:10px;
            padding: 2px 4px;
            border-radius: 4px;
            font-weight: bold;
            color: #fff;
            display: inline-block;
            font-size: 11px;
        }

        .status-approved { background-color: #28a745; }
        .status-pending { background-color: #ffc107; color: #000; }
        .status-rejected { background-color: #dc3545; }

        /* TABLE WITHOUT BORDERS */
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }

        th {
            padding: 7px;
            font-size: 11px;
            background: #f2f2f2;
        }

        td {
            padding: 6px;
            font-size: 11px;
        }

        table.items-table th,
        table.items-table td {
            border: 1px solid #bbb; /* Items table only */
        }

        /* SIGNATURE TABLE */
        .signature-table {
            margin-top: 40px;
            text-align: center;
        }

        .signature-table td {
            vertical-align: top;
            padding: 10px 5px;
        }

        .signature-img {
            height: 60px;
            display: block;
            margin: 0 auto 5px auto;
            object-fit: contain; /* ensures proper display */
        }

        .signature-line {
            border-bottom: 1px solid #000;
            width: 80%;
            height: 40px;
            margin: 0 auto 5px auto;
        }
    </style>
</head>

<body>

<div class="container">

    <!-- HEADER FIXED -->
    <table class="header-table" width="100%">
        <tr>
            <td width="40%">
                <div class="company-info">
                    <img src="<?= base_url('/uploads/logo/' . $c_logo) ?>" alt="Company Logo">
                    <h3><?= $c_name ?></h3>
                    <p>
                        <?= nl2br($c_address1) ?><br>
                        <?= $c_city ?>, <?= $c_state ?> - <?= $c_zipcode ?><br>
                        Phone: <?= $c_number ?><br>
                        Email: <?= $c_email ?>
                    </p>
                </div>
            </td>

            <td width="60%" style="text-align:right;">
                <div class="indent-title">INDENT</div>
                <div><strong>Indent No:</strong> <?= $indent->indent_no ?></div>
                <div><strong>Date:</strong> <?= date('d-M-Y', strtotime($indent->created_datetime)) ?></div>
                <div><strong>Created By:</strong> <?= $created_by ?></div>
                <div><strong>Project ID:</strong> <?= $project_name ?></div>
                <div><strong>Location:</strong> <?= ucfirst($indent->location) ?></div>
                <div><strong>Site:</strong> <?= $indent->site ?></div>

                <div><strong>Status:</strong>
                    <?php if ($indent->status == 'approved') { ?>
                        <span class="status-box status-approved">Approved L-2</span>
                    <?php } elseif ($indent->status == 'pending') { ?>
                        <span class="status-box status-pending">Pending</span>
                    <?php } elseif ($indent->status == 'rejected') { ?>
                        <span class="status-box status-rejected">Rejected</span>
                    <?php } ?>
                </div>
            </td>
        </tr>
    </table>

    <!-- ITEMS TABLE -->
    <h4>Indent Items</h4>
    <table class="items-table">
        <thead>
        <tr>
            <th>Sl</th>
            <th>Product</th>
            <th>Brand</th>
            <th>Category</th>
            <th>Item Type</th>
            <th>Description</th>
            <th>Qty</th>
            <th>UOM</th>
            <th>Remark</th>
        </tr>
        </thead>

        <tbody>
        <?php $i = 1; foreach ($items as $item) { ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= $item->product_name ?></td>
                <td><?= $item->brand_name ?? '--' ?></td>
                <td><?= $item->category_name ?? '--' ?></td>
                <td><?= $item->item_type_name ?? '--' ?></td>
                <td><?= $item->desc ?></td>
                <td><?= $item->qty ?></td>
                <td><?= $item->uom ?></td>
                <td><?= $item->remark ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <!-- SIGNATURES TABLE (NO BORDERS) -->
    <table class="signature-table" width="100%">
        <tr>

            <!-- Requested By -->
            <td width="25%">
                <?php if (!empty($requested_signature)) { ?>
                    <img src="<?= base_url('/uploads/document/signature/' . $requested_signature) ?>" class="signature-img">
                <?php } else { ?>
                    <div class="signature-line"></div>
                <?php } ?>

                <strong>Requested By</strong><br>
                <?= $requested_by_name ?><br>
                Date: <?= date('d-M-Y', strtotime($indent->created_datetime)) ?>
            </td>

            <!-- Verified By -->
            <td width="25%">
                <?php if (!empty($verified_signature)) { ?>
                    <img src="<?= base_url('/uploads/document/signature/' . $verified_signature) ?>" class="signature-img">
                <?php } else { ?>
                    <div class="signature-line"></div>
                <?php } ?>

                <strong style="margin: left 0%;">Verified By</strong><br>
                <?= $verified_by_name ?? '______________' ?>
				<br>
                Date: <?= $indent->verify_date ? date('d-M-Y', strtotime($indent->verify_date)) : '______________' ?>
            </td>

            <!-- Level-1 Approved -->
            <td width="25%">
                <?php if (!empty($level1_signature)) { ?>
                    <img src="<?= base_url('/uploads/document/signature/' . $level1_signature) ?>" class="signature-img">
                <?php } else { ?>
                    <div class="signature-line"></div>
                <?php } ?>

                <strong>Level-1 Approved By</strong><br>
                <?= $level1_by_name ?? '______________' ?><br>
                Date: <?= $indent->middle_changed_date ? date('d-M-Y', strtotime($indent->middle_changed_date)) : '______________' ?>
            </td>

            <!-- Final Approved -->
            <td width="25%">
                <?php if (!empty($final_signature)) { ?>
                    <img src="<?= base_url('/uploads/document/signature/' . $final_signature) ?>" class="signature-img">
                <?php } else { ?>
                    <div class="signature-line"></div>
                <?php } ?>

                <strong>Final Approved By</strong><br>
                <?= $final_by_name ?? '______________' ?><br>
                Date: <?= $indent->status_changed_date ? date('d-M-Y', strtotime($indent->status_changed_date)) : '______________' ?>
            </td>

        </tr>
    </table>

</div>

</body>
</html>
