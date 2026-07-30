<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum GradeImportRowStatusEnum: string
{
    use EnumToArray;

    case PENDING = 'pending'; // Chua xu ly
    case VALID = 'valid'; // Du lieu hop le sau khi kiem tra
    case IMPORTED = 'imported'; // Da ghi vao ket qua diem
    case FAILED = 'failed'; // Co loi, khong import duoc
    case SKIPPED = 'skipped'; // Bo qua co chu dich
}
