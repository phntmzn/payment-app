<?php
session_start();
require __DIR__ . '/../vendor/autoload.php';

use App\Shop\Products;
use App\Cart\Cart;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Cart::add((int)$_POST['product_id']);
    header("Location: cart.php");
    exit;
}

$products = Products::all();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Shop</title>
</head>
<body>

<h1>Shop</h1>

<?php foreach ($products as $id => $product): ?>
  <div>
    <strong><?= htmlspecialchars($product['name']) ?></strong><br>
    $<?= number_format($product['price'], 2) ?>
    <form method="POST">
      <input type="hidden" name="product_id" value="<?= $id ?>">
      <button type="submit">Add to Cart</button>
    </form>
  </div>
  <hr>
<?php endforeach; ?>

<a href="cart.php">View Cart</a>

</body>
</html>