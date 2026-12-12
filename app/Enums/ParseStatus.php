<?php

namespace App\Enums;

enum ParseStatus: string
{
    case Parsed = 'parsed';
    case Failed = 'failed';
}
