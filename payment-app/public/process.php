<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../vendor/autoload.php';

use App\Security\Validator;
use App\Payment\PaymentGateway;

$data = $_POST;

Validator::validatePaymentData($data);

$gateway = new PaymentGateway();
$result = $gateway->charge($data);

if ($result === true) {
    header("Location: success.php");
} else {
    header("Location: error.php");
}
exit;