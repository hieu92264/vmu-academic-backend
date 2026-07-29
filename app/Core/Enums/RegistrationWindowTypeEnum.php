<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum RegistrationWindowTypeEnum: string
{
    use EnumToArray;
    case MAIN = 'Main'; // đăng ký chính thức
    case ADD_MORE = 'Add More'; // đăng ký bổ sung
    case SUMMER_TERM = 'Summer Term'; // đăng ký học kỳ hè
}
