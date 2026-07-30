<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum RegistrationAttemptActionEnum: string
{
    use EnumToArray;

    case REGISTER = 'register'; // Dang ky hoc phan
    case ADD_COURSE = 'add_course'; // Dang ky bo sung hoc phan
    case DROP_COURSE = 'drop_course'; // Rut hoc phan
    case CANCEL = 'cancel'; // Huy dang ky/yeu cau
}
