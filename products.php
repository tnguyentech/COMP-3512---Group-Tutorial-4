<?php
session_start();

$products = [

    "Apple" => 1,
    "Banana" => 2,
    "Orange" => 3

];

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_GET['item'])) {
    $selectedItem = $_GET['item'];

    if (isset($products[$selectedItem])) {
        $_SESSION['cart'][] = [
            "name" => $selectedItem,
            "price" => $products[$selectedItem]
        ];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
</head>
<body>
    <h1>Products</h1>
    <table border="1" cellpadding="8">
        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Action</th>
        </tr>

        <?php foreach ($products as $name => $price): ?>
            <tr>
                <td><?php echo htmlspecialchars($name); ?></td>
                <td>$<?php echo $price; ?></td>
                <td>
                    <a href="products.php?item=<?php echo $name; ?>">Add to Cart</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <br>
    <a href="cart.php">View Cart</a>
</body>
</html>
