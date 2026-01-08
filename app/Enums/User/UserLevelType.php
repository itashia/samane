<?php

namespace App\Enums\User;

enum UserLevelType: string
{
    case ADVISOR = 'consultant_app';
    case STUDENT = 'student_app';
}
