<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $item = $_POST["item"];
    $price = $_POST["price"];
    $quantity = $_POST["quantity"];


    function computeSubtotal($price, $quantity) {
        return $price * $quantity;
    }

    function computeDiscount($subtotal) {
        return $subtotal * 0.10;
    }

    function computeTax($amount) {
        return $amount * 0.12;
    }

    function computeFinalAmount($subtotal, $discount, $tax) {
        return ($subtotal - $discount) + $tax;
    }

    function formatCurrency($amount) {
        return "₱ " . number_format(round($amount, 2), 2);
    }

    // BUILT-IN FUNCTIONS

    $itemUpper = strtoupper($item);
    $nameLength = strlen($item);

    // COMPUTATIONS

    $subtotal = computeSubtotal($price, $quantity);
    $discount = computeDiscount($subtotal);
    $tax = computeTax($subtotal - $discount);
    $finalAmount = computeFinalAmount($subtotal, $discount, $tax);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Transaction Summary</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow mx-auto" style="max-width:600px;">

        <div class="card-header bg-success text-white text-center">
            <h4>Transaction Summary</h4>
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th>Item Name</th>
                    <td><?php echo $itemUpper; ?> (<?php echo $nameLength; ?> chars)</td>
                </tr>

                <tr>
                    <th>Price</th>
                    <td><?php echo formatCurrency($price); ?></td>
                </tr>

                <tr>
                    <th>Quantity</th>
                    <td><?php echo $quantity; ?></td>
                </tr>

                <tr>
                    <th>Subtotal</th>
                    <td><?php echo formatCurrency($subtotal); ?></td>
                </tr>

                <tr>
                    <th>Discount (10%)</th>
                    <td><?php echo formatCurrency($discount); ?></td>
                </tr>

                <tr>
                    <th>Tax (12%)</th>
                    <td><?php echo formatCurrency($tax); ?></td>
                </tr>

                <tr class="table-success">
                    <th>Final Amount to Pay</th>
                    <td><strong><?php echo formatCurrency($finalAmount); ?></strong></td>
                </tr>

            </table>

            <div class="text-center">
                <a href="index.php" class="btn btn-secondary">
                    New Transaction
                </a>
            </div>

        </div>

    </div>

</div>

</body>
</html>