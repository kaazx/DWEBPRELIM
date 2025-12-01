<?php 
$name = "Rasmus";

$greeting = "Hello, ";

if ($name) {
    $greeting = $greeting . $name;
}

$product = "Fur Coat";

$cost = 999;

for ($i=1; $i <= 10; $i++) {
    $subtotal = $cost * $i;
    $discount = ($cost/100) * $i;
    $totals = ["quantity" => $i, "price" => ($subtotal - $discount)];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Boutique - Tops Page</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <?= require 'includes/header.php' ?>
    <h2><?= $greeting ?></h2>
    <h2><?= $product . " Discounts"?></h2>

    <table>
        <tr>
            <th>PACKS</th>
            <th>PRICE</th>
        </tr>

        <tr>
            <td>1</td>
            <td>$999</td>
        </tr>

        <tr>
            <td>2</td>
            <td>$1998</td>
        </tr>

        <tr>
            <td>3</td>
            <td>$2997</td>
        </tr>
    </table>

    <?= include 'includes/footer.php' ?>
</body>
</html>