<?php
namespace App\Classes\HTML;

use App\Classes\Utils\Arquivo;

class JS extends Tag{

    private function __construct(private string $arquivo = '') {
        Arquivo::existe($arquivo,"Arquivo JavaScript não encontrado: ");
        
        parent::__construct('script',true);
        $this->atributo('type', 'text/js');
        $this->atributo('src', $this->arquivo);
    }
}