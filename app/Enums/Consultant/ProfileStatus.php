<?php

namespace App\Enums\Consultant;

enum ProfileStatus: string
{
    case PENDING = 'pending';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'در انتظار تایید',
            self::APPROVED => 'تایید شده',
            self::REJECTED => 'رد شده',
        };
    }
}
