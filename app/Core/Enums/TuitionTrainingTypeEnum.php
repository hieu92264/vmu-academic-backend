<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum TuitionTrainingTypeEnum: string
{
    use EnumToArray;

    case STANDARD = 'STANDARD'; // dai tra / chinh quy tieu chuan
    case INTERNATIONAL = 'INTERNATIONAL'; // he dao tao quoc te
    case ADVANCED = 'ADVANCED'; // chuong trinh tien tien / nang cao
    case HIGH_QUALITY = 'HIGH_QUALITY'; // chuong trinh chat luong cao
    case SECOND_DEGREE = 'SECOND_DEGREE'; // van bang 2
    case WORK_STUDY = 'WORK_STUDY'; // vua lam vua hoc / he di lam
    case TRANSFER = 'TRANSFER'; // lien thong
    case DISTANCE = 'DISTANCE'; // tu xa
}
