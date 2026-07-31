<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum StudentProgramStatusEnum: string
{
    use EnumToArray;

    case STUDYING = 'studying';
    case TRANSFERRED = 'transferred';
    case GRADUATED = 'graduated';
    case SUSPENDED = 'suspended';
    case ENDED = 'ended';
}
