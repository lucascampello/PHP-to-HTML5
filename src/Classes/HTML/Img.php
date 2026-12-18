<?php
namespace App\Classes\HTML;

use App\Classes\Utils\Arquivo;
use App\Classes\Utils\Importar;
use App\Enums\TSF;

class Img extends Tag {
    use Importar;
    private function __construct(string $arquivo, string $alt = '') {
        Arquivo::existe($arquivo);
        parent::__construct(TSF::IMG);
        $this->atributo("src", $arquivo);
        if($alt)
            $this->atributo("alt", $alt);
    }
}