<?php 
    $username = 'Jorlyn';
    $greeting = "Hello, " . $username . '!';
    $offer = [
        [$item = 'Rose'],
        [$quantity = 3],
        [$price = 100],
        [$discPrice = 98]
    ];
    $usual_price = $quantity * $price;
    $offer_price = $quantity * $discPrice;
    $saving = $usual_price - $offer_price;

?>



<?php include 'includes/header.php'; ?>

<!DOCTYPE html>
<body>
    <h1><?= $greeting ?></h1>
    <p>The usual price of <?= $quantity ?> stems of <?= $item ?> is <?= $usual_price ?> pesos</p>
    <p>Offer Price: <?= $offer_price ?> pesos</p>
    <p>The offer price if you buy <?= $quantity ?> stems of  <?= $item ?> is: <?= $offer_price ?> pesos</p>
    <p class= "button" >Save: <?= $saving ?> pesos</p>
    <p>You can save at least <?= $saving ?> pesos, if you buy <?= $quantity ?> stems of  <?= $item ?>. </p>
    <p>The discounted price per stem is <?= $discPrice ?> pesos and the actual price is <?= $price ?> per stem.</p>
</body>
    


<?php include 'includes/footer.php'; ?>