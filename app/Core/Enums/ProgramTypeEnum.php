<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum ProgramTypeEnum: string
{
    use EnumToArray;

    case STANDARD = 'STANDARD'; // Chuong trinh tieu chuan
    case ADVANCED = 'ADVANCED'; // Chuong trinh tien tien
    case HIGH_QUALITY = 'HIGH_QUALITY'; // Chuong trinh nang cao/chat luong cao
    case SELECTED_CLASS = 'SELECTED_CLASS'; // Lop chon
    case TRANSFER = 'TRANSFER'; // Lien thong
    case WORK_STUDY = 'WORK_STUDY'; // Vua lam vua hoc
    case SECOND_DEGREE = 'SECOND_DEGREE'; // Van bang hai
    case INTERNATIONAL = 'INTERNATIONAL'; // Chuong trinh quoc te
    case DISTANCE = 'DISTANCE'; // Dao tao tu xa
}
