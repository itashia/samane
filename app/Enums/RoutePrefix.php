<?php

namespace App\Enums;

enum RoutePrefix: string
{
    case ADMIN = 'admin';
    case EXAM = 'exam';
    case STUDENT_APP = 'student_app';
    case CONSULATANT_APP = 'consultant_app';
    case MAIN = 'main';
    case AUTH = 'auth';
}
