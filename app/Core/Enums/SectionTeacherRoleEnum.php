<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum SectionTeacherRoleEnum: string
{
    use EnumToArray;

    case PRIMARY = 'primary'; // Giang vien phu trach chinh
    case ASSISTANT = 'assistant'; // Tro giang/phu giang
    case SUBSTITUTE = 'substitute'; // Giang vien day thay
}
