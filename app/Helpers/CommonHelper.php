<?php

namespace App\Helpers;

use App\Constants\CommonConstants;
class CommonHelper
{
    public static function getBrandTheme()
    {
        return CommonConstants::BRAND_COLORS[CommonConstants::BRAND_NAME] ?? CommonConstants::BRAND_COLORS['hemito'];
    }
}
