<?php

namespace App\Enums\User;

enum EducationalField: string
{
    case EXPERIMENTAL = 'experimental';
    case MATHEMATICS = 'mathematics';
    case HUMANITIES = 'humanities';
    case MIDDLE_SCHOOL = 'middle_school';

    public function label(): string
    {
        return match ($this) {
            self::EXPERIMENTAL => 'رشته تجربی',
            self::MATHEMATICS => 'رشته ریاضی',
            self::HUMANITIES => 'رشته انسانی',
            self::MIDDLE_SCHOOL => 'متوسطه اول',
        };
    }
}
