<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum EnrollmentActionEnum: string
{
    use EnumToArray;

    case REGISTER = 'REGISTER'; // "Đăng ký",
    case UPDATE = 'UPDATE'; // "Cập nhật",
    case WITHDRAW_REQUEST = 'WITHDRAW_REQUEST'; // "Yêu cầu rút học phần",
    case WITHDRAW_APPROVE = 'WITHDRAW_APPROVE'; // "Duyệt rút học phần",
    case CANCEL = 'CANCEL'; // "Hủy đăng ký",
    case SYSTEM_LOCK = 'SYSTEM_LOCK'; // "Hệ thống khóa",
    case IMPORT = 'IMPORT'; // "Nhập dữ liệu"
}
