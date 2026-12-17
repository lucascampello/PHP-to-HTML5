<?php

namespace App\Enums;

enum TECNICA : string {
    case CODE = 'code';
    case VAR = 'var';
    case CITE = 'cite';
    case ABBR = 'abbr';
    case TIME = 'time';
    case SUB = 'sub';
    case SUP = 'sup';
    case KBD = 'kbd';
    case WBR = 'wbr';
};