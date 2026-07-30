<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum SpecialGradeCodeEnum: string
{
    use EnumToArray;

    case I = 'I'; // Hoan thi co phep
    case R = 'R'; // Mien hoc va cong nhan tin chi
    case M = 'M'; // Mien thi hoac diem thuong
}
