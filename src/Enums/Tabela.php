<?php

namespace App\Enums;

enum TABELA : string {
    case TABLE = 'table';
    case TR = 'tr';
    case TH = 'th';
    case TD = 'td';
    case CAPTION = 'caption';
    case THEAD = 'thead';
    case TBODY = 'tbody';
}