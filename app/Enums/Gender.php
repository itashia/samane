<?php

namespace App\Enums;

enum Gender: string
{
    case MALE = 'male';
    case FEMALE = 'female';
    case OTHER = 'other';

    public function label(): string
    {
        return match($this) {
            self::MALE => 'مرد',
            self::FEMALE => 'زن',
            self::OTHER => 'سایر'
        };
    }

    public static function toArray(): array
    {
        return array_column(self::cases(), 'value');
    }
}
