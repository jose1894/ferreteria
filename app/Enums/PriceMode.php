<?php

namespace App\Enums;

enum PriceMode: string
{
    case Global = 'global';
    case Branch = 'branch';
    case Promotion = 'promotion';
}
