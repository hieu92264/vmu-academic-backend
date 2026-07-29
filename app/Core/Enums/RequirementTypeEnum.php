<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum RequirementTypeEnum: string
{
    use EnumToArray;

    case REQUIRED = 'REQUIRED'; // tin chi bat buoc
    case NOT_REQUIRED = 'NOT_REQUIRED'; // tin chi tu chon
    case OPTIONAL = 'OPTIONAL'; // khong bat buoc/bo tro
}
