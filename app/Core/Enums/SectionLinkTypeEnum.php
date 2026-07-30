<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum SectionLinkTypeEnum: string
{
    use EnumToArray;

    case REQUIRED = 'required'; // Bat buoc dang ky kem
    case OPTIONAL = 'optional'; // Tuy chon dang ky kem
    case ALTERNATIVE = 'alternative'; // Chon mot trong cac nhom lien ket
}
