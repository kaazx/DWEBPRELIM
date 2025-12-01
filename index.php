<?php 
$username = "Rasmus";

$greeting = "Hello, ";

$offer = ["Fur Coat", 2, 999, 899];

$usual_price = $offer[1] * $offer[2];

$offer_price = $offer[1] * $offer[3];

$saving = $usual_price - $offer_price;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Boutique</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <?= require 'includes/header.php' ?>
    <h2>SEASONAL OFFER</h2>
    <h2><?= $greeting . $username ?></h2>

    <div class="button">
        <p>Save <?= "$" . $saving ?></p>
    </div>
    
    <p>You must purchase <?= $offer[1] . " of our exclusive " . $offer[0] . " to enjoy it for $". $offer_price . " instead of $" . $usual_price . "." ?> </p>

    <?= include 'includes/footer.php' ?>
</body>
</html>