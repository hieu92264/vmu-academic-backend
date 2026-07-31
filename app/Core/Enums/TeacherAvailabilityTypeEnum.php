<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum TeacherAvailabilityTypeEnum: string
{
    use EnumToArray;

    case AVAILABLE = 'available'; // Co the day trong khung thoi gian nay
    case UNAVAILABLE = 'unavailable'; // Khong the day trong khung thoi gian nay
    case PREFERRED = 'preferred'; // Uu tien/muon day trong khung thoi gian nay
}
