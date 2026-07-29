<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum EnrollmentTypeEnum: string
{
    use EnumToArray;

    case NORMAL = 'NORMAL'; // DANG KY HOC BINH THUONG
    case RETAKE = 'RETAKE'; // DANG KY HOC LAI
    case IMPROVE_GRADE = 'IMPROVE_GRADE'; // DANG KY HOC CAI THIEN
    case AHEAD_OF_PLAN = 'AHEAD_OF_PLAN'; // DANG KY HOC VUOT
    case SUMMER_TERM = 'SUMMER_TERM'; // DANG KY HOC HE
    case GRADUATION = 'GRADUATION'; // DANG KY TOT NGHIEP
    case INTERNSHIP = 'INTERNSHIP'; // DANG KY THUC TAP
    case SECOND_PROGRAM = 'SECOND_PROGRAM'; // DANG KY CHUONG TRINH HOC VAN BANG 2
}
