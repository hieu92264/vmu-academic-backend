<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum GradeImportTypeEnum: string
{
    use EnumToArray;

    case X_SCORE = 'X_SCORE';
    case Y_SCORE = 'Y_SCORE';
    case PASS_FAIL = 'PASS_FAIL';
}
