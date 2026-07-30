<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum CourseRequestStatusEnum: string
{
    use EnumToArray;

    case PENDING = 'pending'; // Dang cho xu ly
    case APPROVED = 'approved'; // Da duyet
    case REJECTED = 'rejected'; // Da tu choi
    case CANCELLED = 'cancelled'; // Sinh vien da huy yeu cau
}
