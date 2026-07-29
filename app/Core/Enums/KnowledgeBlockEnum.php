<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum KnowledgeBlockEnum: string
{
    use EnumToArray;

    case GENERAL_EDUCATION = 'GENERAL_EDUCATION'; // kiến thức đại cương
    case BASIC_MAJOR = 'BASIC_MAJOR'; // Kiến thức cơ sở ngành
    case MAJOR_CORE = 'MAJOR_CORE'; // Kiến thức ngành
    case SPECIALIZED = 'SPECIALIZED'; // kiến thức chuyên ngành
    case INTERNSHIP_GRADUATION = 'INTERNSHIP_GRADUATION'; //thực tập tốt nghiệp
    case PHYSICAL_EDUCATION = 'PHYSICAL_EDUCATION'; // giáo dục thể chất
    case DEFENSE_SECURITY = 'DEFENSE_SECURITY'; // giáo dục quốc phòng an ninh
}
