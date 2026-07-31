<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum TeacherWorkloadStatusEnum: string
{
    use EnumToArray;

    case DRAFT = 'draft'; // Dang du kien phan cong
    case CONFIRMED = 'confirmed'; // Da xac nhan dinh muc/phan cong
    case LOCKED = 'locked'; // Da khoa sau khi chot ke hoach
}
