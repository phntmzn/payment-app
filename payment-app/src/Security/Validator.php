<?php
namespace App\Security;

class Validator
{
    public static function validatePaymentData(array $data): void
    {
        foreach (['card_name','card_number','exp_month','exp_year','cvv'] as $field) {
            if (empty($data[$field])) {
                throw new \Exception("Missing field: $field");
            }
        }
    }
}