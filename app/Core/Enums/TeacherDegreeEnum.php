<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum TeacherDegreeEnum: string
{
    use EnumToArray;
    case BACHELOR = 'bachelor'; // cu nhan
    case ENGINEER = 'engineer'; // ky su
    case MASTER = 'master'; // thac si
    case DOCTOR = 'doctor'; // tien si
    case ASSOCIATE_PROF = 'associate_prof'; // pho giao su
    case PROFESSOR = 'professor'; // giao su
    case OTHER = 'other'; // khac
}
