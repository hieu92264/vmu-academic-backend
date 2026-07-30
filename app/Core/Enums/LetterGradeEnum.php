<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum LetterGradeEnum: string
{
    use EnumToArray;

    case A_PLUS = 'A+';
    case A = 'A';
    case A_MINUS = 'A-';
    case B_PLUS = 'B+';
    case B = 'B';
    case B_MINUS = 'B-';
    case C_PLUS = 'C+';
    case C = 'C';
    case C_MINUS = 'C-';
    case D_PLUS = 'D+';
    case D = 'D';
    case D_MINUS = 'D-';
    case F = 'F';
}
