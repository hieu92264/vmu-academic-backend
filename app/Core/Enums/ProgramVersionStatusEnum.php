<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum ProgramVersionStatusEnum: string
{
    use EnumToArray;

    case DRAFT = 'draft'; // Dang soan thao, chua ap dung
    case PUBLISHED = 'published'; // Da cong bo va duoc ap dung cho sinh vien
    case ARCHIVED = 'archived'; // Ngung ap dung cho khoa moi, chi giu lich su
}
