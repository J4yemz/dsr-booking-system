<?php

namespace App\Enums;

enum BookingType: string
{
    case DayUse = 'day_use';
    case Overnight = 'overnight';

    public function label(): string
    {
        return match ($this) {
            self::DayUse => 'Day Use (8:00 AM - 5:00 PM)',
            self::Overnight => 'Overnight Stay',
        };
    }
}
