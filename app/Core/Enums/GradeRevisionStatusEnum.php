<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum GradeRevisionStatusEnum: string
{
    use EnumToArray;

    case PENDING = 'pending'; // Dang cho duyet/xu ly
    case APPROVED = 'approved'; // Da duyet nhung chua ap dung
    case REJECTED = 'rejected'; // Bi tu choi
    case APPLIED = 'applied'; // Da ap dung vao ket qua diem
    case ROLLED_BACK = 'rolled_back'; // Thay doi da duoc rollback
}
