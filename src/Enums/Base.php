<?php

namespace App\Enums;

enum BASE : string {
    case HTML = 'html';
    case HEAD = 'head';
    case BODY = 'body';
    case TITLE = 'title';
    case META = 'meta';
    case LINK = 'link';
    case STYLE = 'style';
    case SCRIPT = 'script';
    case NOSCRIPT = 'noscript';
    case BASE = 'base';
}