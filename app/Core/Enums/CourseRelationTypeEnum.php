<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum CourseRelationTypeEnum: string
{
    use EnumToArray;

    case PREREQUISITE = 'prerequisite'; // Hoc phan tien quyet
    case PRIOR = 'prior'; // Hoc phan hoc truoc
    case COREQUISITE = 'corequisite'; // Hoc phan song hanh
    case EQUIVALENT = 'equivalent'; // Hoc phan tuong duong
    case REPLACEMENT = 'replacement'; // Hoc phan thay the
}
