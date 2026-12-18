<?php
namespace App\Classes\HTML;

use App\Classes\Utils\Arquivo;
use App\Classes\Utils\Importar;
use App\Enums\TCF;

class JS extends Tag{
    use Importar;
    private function __construct(private string $arquivo = '') {
        Arquivo::existe($arquivo,"Arquivo JavaScript não encontrado: ");
        
        parent::__construct(TCF::SCRIPT);
        $this->atributo('type', 'text/js');
        $this->atributo('src', $this->arquivo);
    }
}