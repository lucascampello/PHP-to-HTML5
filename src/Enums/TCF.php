<?php

namespace App\Enums;

enum TCF : string {
    // Estrutura e Metadados
    case HTML = 'html';
    case HEAD = 'head';
    case TITLE = 'title';
    case STYLE = 'style';
    case SCRIPT = 'script';
    case NOSCRIPT = 'noscript';
    case TEMPLATE = 'template';
    case BODY = 'body';

    // Seções e Layout
    case HEADER = 'header';
    case FOOTER = 'footer';
    case NAV = 'nav';
    case MAIN = 'main';
    case SECTION = 'section';
    case ARTICLE = 'article';
    case ASIDE = 'aside';
    case DIV = 'div';
    case ADDRESS = 'address';

    // Títulos e Texto
    case H1 = 'h1';
    case H2 = 'h2';
    case H3 = 'h3';
    case H4 = 'h4';
    case H5 = 'h5';
    case H6 = 'h6';
    case P = 'p';
    case SPAN = 'span';
    case A = 'a';
    case STRONG = 'strong';
    case EM = 'em';
    case B = 'b';
    case I = 'i';
    case U = 'u';
    case S = 's';
    case SMALL = 'small';
    case MARK = 'mark';
    case SUB = 'sub';
    case SUP = 'sup';
    case CODE = 'code';
    case PRE = 'pre';
    case BLOCKQUOTE = 'blockquote';
    case CITE = 'cite';
    case Q = 'q';
    case ABBR = 'abbr';
    case TIME = 'time';
    case DEL = 'del';
    case INS = 'ins';
    case KBD = 'kbd';
    case SAMP = 'samp';
    case VAR = 'var';
    case DFN = 'dfn';
    case BDI = 'bdi';
    case BDO = 'bdo';
    case DATA = 'data';

    // Listas
    case UL = 'ul';
    case OL = 'ol';
    case LI = 'li';
    case DL = 'dl';
    case DT = 'dt';
    case DD = 'dd';
    case MENU = 'menu';

    // Tabelas
    case TABLE = 'table';
    case CAPTION = 'caption';
    case COLGROUP = 'colgroup';
    case THEAD = 'thead';
    case TBODY = 'tbody';
    case TFOOT = 'tfoot';
    case TR = 'tr';
    case TH = 'th';
    case TD = 'td';

    // Formulários
    case FORM = 'form';
    case LABEL = 'label';
    case TEXTAREA = 'textarea';
    case BUTTON = 'button';
    case SELECT = 'select';
    case OPTGROUP = 'optgroup';
    case OPTION = 'option';
    case DATALIST = 'datalist';
    case FIELDSET = 'fieldset';
    case LEGEND = 'legend';
    case OUTPUT = 'output';
    case PROGRESS = 'progress';
    case METER = 'meter';

    // Mídia e Gráficos
    case PICTURE = 'picture';
    case AUDIO = 'audio';
    case VIDEO = 'video';
    case CANVAS = 'canvas';
    case SVG = 'svg';
    case IFRAME = 'iframe';
    case OBJECT = 'object';
    case FIGURE = 'figure';
    case FIGCAPTION = 'figcaption';
    case MAP = 'map';

    // Interativos
    case DETAILS = 'details';
    case SUMMARY = 'summary';
    case DIALOG = 'dialog';
    case SLOT = 'slot';
}