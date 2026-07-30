<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum RegistrationAttemptFailureCodeEnum: string
{
    use EnumToArray;

    case SCHEDULE_CONFLICT = 'schedule_conflict'; // Trung lich hoc/thi
    case CLASS_FULL = 'class_full'; // Lop hoc phan het cho
    case MISSING_PREREQUISITE = 'missing_prerequisite'; // Chua dat hoc phan tien quyet
    case CREDIT_LIMIT_EXCEEDED = 'credit_limit_exceeded'; // Vuot gioi han tin chi
    case TUITION_DEBT = 'tuition_debt'; // Con no hoc phi
    case REGISTRATION_WINDOW_CLOSED = 'registration_window_closed'; // Ngoai thoi gian dang ky
    case DUPLICATE_ENROLLMENT = 'duplicate_enrollment'; // Da dang ky hoc phan/lop hoc phan nay
    case UNKNOWN = 'unknown'; // Ly do khac hoac chua phan loai
}
