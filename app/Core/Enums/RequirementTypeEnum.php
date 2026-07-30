<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum RequirementTypeEnum: string
{
    use EnumToArray;

    case REQUIRED = 'required'; // Bat buoc
    case ELECTIVE = 'elective'; // Tu chon trong khung chuong trinh
    case OPTIONAL = 'optional'; // Tuy chon them/bo tro
}
