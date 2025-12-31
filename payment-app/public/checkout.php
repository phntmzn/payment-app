<!DOCTYPE html>
<html>
<head>
  <title>Checkout</title>
</head>
<body>

<h1>Checkout</h1>

<form action="process.php" method="POST">
  <input name="card_name" placeholder="Cardholder Name" required>
  <input name="card_number" placeholder="Card Number" required>
  <input name="exp_month" placeholder="MM" required>
  <input name="exp_year" placeholder="YYYY" required>
  <input name="cvv" placeholder="CVV" required type="password">
  <button type="submit">Pay Now</button>
</form>

</body>
</html>