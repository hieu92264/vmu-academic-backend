<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum AssessmentTypeEnum: string
{
    use EnumToArray;
//    X = điểm quá trình
//    Y = điểm thi / đánh giá kết thúc học phần
//    Z = điểm đánh giá học phần cuối cùng
    case TYPE_1 = 'Z = 0.5X + 0.5Y';
    case TYPE_2 = 'Z = Y';
    case TYPE_3 = 'Z = X';
    case PASS_FAIL = 'Z = PASS/FAIL';
}
