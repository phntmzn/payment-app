<?php
namespace App\Payment;

class PaymentGateway
{
    public function charge(array $data): bool
    {
        /*
          🚨 IMPORTANT:
          - Send data directly to Stripe / PayPal / Square
          - Or better: receive a TOKEN from JS instead of raw card data
        */
        return true; // placeholder
    }
}