<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum DepartmentEnum: string
{
    use EnumToArray;
    case UNIVERSITY = 'university'; // truong dai hoc/ dai hoc
    case FACULTY = 'faculty'; // khoa/vien
    case OFFICE = 'office'; // phong ban
    case CENTER = 'center'; // trung tam
    case DIVISION = 'division'; // bo mon

}
