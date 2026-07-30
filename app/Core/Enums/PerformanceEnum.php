<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum PerformanceEnum: string
{
    use EnumToArray;

//3.60 - 4.00 => EXCELLENT     // Xuất sắc
//3.20 - 3.59 => VERY_GOOD     // Giỏi
//2.50 - 3.19 => GOOD          // Khá
//2.00 - 2.49 => AVERAGE       // Trung bình
//1.00 - 1.99 => WEAK          // Yếu
//0.00 - 0.99 => POOR          // Kém

    case EXCELLENT = 'EXCELLENT'; // Xuất sắc
    case VERY_GOOD = 'VERY_GOOD'; // Giỏi
    case GOOD = 'GOOD';           // Khá
    case AVERAGE = 'AVERAGE';     // Trung bình
    case WEAK = 'WEAK';           // Yếu
    case POOR = 'POOR';           // Kém
}
