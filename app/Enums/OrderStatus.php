<?php

namespace App\Enums;

enum OrderStatus: int
{
    case Pending = 1;      // Ожидает обработки
    case Paid = 2;         // Оплачен
    case Shipped = 3;      // Отправлен
    case Delivered = 4;    // Доставлен
    case Cancelled = 5;    // Отменён

    public function label(): string
    {
        return match($this) {
            self::Pending => 'Ожидает обработки',
            self::Paid => 'Оплачен',
            self::Shipped => 'Отправлен',
            self::Delivered => 'Доставлен',
            self::Cancelled => 'Отменён',
        };
    }
}
