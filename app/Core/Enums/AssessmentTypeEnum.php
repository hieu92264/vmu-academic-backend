<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum AssessmentTypeEnum: string
{
    use EnumToArray;
//    X = điểm quá trình
//    Y = điểm thi / đánh giá kết thúc học phần
//    Z = điểm đánh giá học phần cuối cùng
    case TYPE_1 = 'TYPE_1';
    case TYPE_2 = 'TYPE_2';
    case TYPE_3 = 'TYPE_3';
    case PASS_FAIL = 'PASS_FAIL';
}
