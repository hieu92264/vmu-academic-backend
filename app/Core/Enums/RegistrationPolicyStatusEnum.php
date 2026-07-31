<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum RegistrationPolicyStatusEnum: string
{
    use EnumToArray;

    case DRAFT = 'draft'; // Dang soan thao, chua ap dung
    case PUBLISHED = 'published'; // Dang/da duoc cong bo ap dung
    case ARCHIVED = 'archived'; // Ngung ap dung, chi giu lich su
}
