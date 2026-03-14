<?php
session_start();

$cart = [];

if (isset($_SESSION['cart'])) {
    $cart = $_SESSION['cart'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cart</title>
</head>
<body>
    <h1>Shopping Cart</h1>

    <?php
    if (count($cart) == 0) {
        echo "Your cart is empty.";
    } else {
        echo "<table border='1'>";
        echo "<tr><th>Item Name</th><th>Price</th></tr>";

        foreach ($cart as $item) {
            echo "<tr>";
            echo "<td>" . $item["name"] . "</td>";
            echo "<td>$" . $item["price"] . "</td>";
            echo "</tr>";
        }

        echo "</table>";
    }
    ?>

    <br>
    <a href="products.php">Continue Shopping</a>
</body>
</html>