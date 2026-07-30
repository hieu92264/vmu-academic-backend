<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum GradeRevisionTypeEnum: string
{
    use EnumToArray;

    case IMPORT = 'import'; // Cap nhat diem tu file import
    case MANUAL_ADJUSTMENT = 'manual_adjustment'; // Sua diem thu cong
    case APPEAL = 'appeal'; // Dieu chinh sau phuc khao
    case ROLLBACK = 'rollback'; // Phuc hoi ve gia tri truoc do
}
