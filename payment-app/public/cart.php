<?php
session_start();
require __DIR__ . '/../vendor/autoload.php';

use App\Shop\Products;
use App\Cart\Cart;

$products = Products::all();
$cart = Cart::items();
$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
  <title>Your Cart</title>
</head>
<body>

<h1>Your Cart</h1>

<?php if (!$cart): ?>
  <p>Cart is empty</p>
<?php else: ?>
  <ul>
    <?php foreach ($cart as $id => $qty):
        $price = $products[$id]['price'];
        $total += $price * $qty;
    ?>
      <li>
        <?= $products[$id]['name'] ?> × <?= $qty ?>
        ($<?= number_format($price * $qty, 2) ?>)
      </li>
    <?php endforeach; ?>
  </ul>

  <strong>Total: $<?= number_format($total, 2) ?></strong><br><br>
  <a href="checkout.php">Checkout</a>
<?php endif; ?>

</body>
</html>