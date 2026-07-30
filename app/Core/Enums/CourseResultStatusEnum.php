<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum CourseResultStatusEnum: string
{
    use EnumToArray;

    case NORMAL = 'normal'; // Ket qua diem thong thuong
    case INCOMPLETE = 'incomplete'; // I - hoan thi co phep
    case RECOGNIZED = 'recognized'; // R - mien hoc va cong nhan tin chi
    case EXEMPTED = 'exempted'; // M - mien thi hoac diem thuong
    case NOT_ELIGIBLE = 'not_eligible'; // Khong du dieu kien du thi
    case BANNED = 'banned'; // Cam thi
    case ABSENT_WITHOUT_PERMISSION = 'absent_without_permission'; // Vang thi khong phep
}
