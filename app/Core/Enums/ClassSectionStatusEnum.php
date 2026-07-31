<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum ClassSectionStatusEnum: string
{
    use EnumToArray;

    case DRAFT = 'draft'; // Moi tao, chua mo dang ky
    case OPEN = 'open'; // Dang mo dang ky
    case CLOSED = 'closed'; // Da dong dang ky
    case CANCELLED = 'cancelled'; // Da huy lop hoc phan
    case IN_PROGRESS = 'in_progress'; // Dang hoc
    case COMPLETED = 'completed'; // Da hoan thanh
}
