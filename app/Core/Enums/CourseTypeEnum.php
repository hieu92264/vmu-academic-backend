<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum CourseTypeEnum: string
{
    use EnumToArray;
    case NORMAL = 'normal'; // hoc phan thong thuong
    case PHYSICAL_EDUCATION = 'physical_education'; // giao duc the chat
    case DEFENSE_SECURITY = 'defense_security'; // giao duc quoc phong - an ninh
    case INTERNSHIP = 'internship'; // thuc tap
    case PROJECT = 'project'; // do an/ bai tap lon/ project mon hoc
    case GRADUATION_THESIS = 'graduation_thesis'; //khoa luan tot nghiep/ do an tot nghiep
}
