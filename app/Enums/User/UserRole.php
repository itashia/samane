<?php

namespace App\Enums\User;

enum UserRole: string
{
    case SUPER_ADMIN = 'super_admin';
    case CONSULTANT = 'consultant';
    case STUDENT = 'student';
    case CONTENT_CREATOR = 'content_creator';
    case OPERATOR = 'operator';
    case MARKETER = 'marketer';
    case RESERVATION_AGENT = 'reservation_agent';
    case SUPERVISOR = 'supervisor';
    case ACCOUNTANT = 'accountant';
    case INSTRUCTOR = 'instructor';
    case STUDENT_RELATIONS = 'student_relations';

    public function label(): string
    {
        return match ($this) {
            self::SUPER_ADMIN => 'مدیریت کل',
            self::CONSULTANT => 'مشاور',
            self::STUDENT => 'دانش آموز',
            self::CONTENT_CREATOR => 'تولید محتوا',
            self::OPERATOR => 'اپراتور',
            self::MARKETER => 'مارکتر',
            self::RESERVATION_AGENT => 'واحد رزرو',
            self::SUPERVISOR => 'ناظر',
            self::ACCOUNTANT => 'حسابدار',
            self::INSTRUCTOR => 'مدرس',
            self::STUDENT_RELATIONS => 'واحد ارتباط با دانش آموزان',
        };
    }
}
