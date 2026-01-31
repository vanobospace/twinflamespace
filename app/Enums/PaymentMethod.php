<?php

namespace App\Enums;

enum PaymentMethod: int
{
    case CashOnDelivery = 1;  // Наложенный платёж
    case Card = 2;            // Картой при получении
    case Online = 3;          // Онлайн-оплата

    public function label(): string
    {
        return match($this) {
            self::CashOnDelivery => 'Наложенный платёж',
            self::Card => 'Картой при получении',
            self::Online => 'Онлайн-оплата',
        };
    }
}
