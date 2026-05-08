<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Policy</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }
        h2 {
            text-align: center;
        }
    </style>
</head>
<body>

    <h2><?php echo $title; ?></h2>

    <p><strong>Policy Title:</strong> <?php echo $title; ?></p>
    <p><strong>Description:</strong></p>
    <div>
        <?php echo html_entity_decode($description); ?>
    </div>

</body>
</html>