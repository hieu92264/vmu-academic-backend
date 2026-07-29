<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum TeachingModeEnum: string
{
    use EnumToArray;

    case OFFLINE = 'OFFLINE';
    case ONLINE = 'ONLINE';
    case BLENDED = 'BLENDED'; // ca online va offline
}
