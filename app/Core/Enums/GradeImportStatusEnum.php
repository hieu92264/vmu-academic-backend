<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum GradeImportStatusEnum: string
{
    use EnumToArray;

    case DRAFT = 'draft'; // Moi tao, chua xu ly
    case PROCESSING = 'processing'; // Dang kiem tra/import du lieu
    case COMPLETED = 'completed'; // Import xong va co the kiem tra ket qua
    case FAILED = 'failed'; // Import that bai
    case PUBLISHED = 'published'; // Da cong bo ket qua
    case ROLLED_BACK = 'rolled_back'; // Da phuc hoi/rollback batch
}
