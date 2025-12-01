<?php 
    $name = 'Jorlyn';
    $greeting = 'Welcome, ' . $name . '!';
    $product = 'Rose';
    $cost = 100;
    $totals = [];

    for($i = 1; $i <= 10; $i++ ){
        $subtotal = $cost * $i;
        $discount = ($cost/100) * (4*$i);
        $total = $subtotal - $discount;
    }

?>
<?php include 'includes/header.php'; ?>

<!DOCTYPE html>
<body>
    <h1><?= $greeting ?></h1>
    
    <h2><?= $product ?> Discounts Per Stems</h2>
    <table>
        <tr>
            <th> Stems </th>
            <th> Price </th>
        </tr>
        <tr>
            <td> 1 </td>
            <td> 100 </td>
        </tr>
        <tr>
            <td> 2 </td>
            <td> 200 </td>
        </tr>
        <tr>
            <td> 3 </td>
            <td> 300 </td>
        </tr>
        <tr>
            <td> 4 </td>
            <td> 400 </td>
        </tr>
        <tr>
            <td> 5 </td>
            <td> 500 </td>
        </tr>
    </table>
</body>

    


<?php include 'includes/footer.php'; ?>