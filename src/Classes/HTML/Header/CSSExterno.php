<?php
namespace App\Classes\HTML\Header;

use App\Classes\HTML\Tag;
use App\Classes\Utils\ArquivoExterno;

class CSSExterno extends Tag{
    private function __construct(private string $arquivo, string $integridade) {
        ArquivoExterno::existe($arquivo,"Arquivo CSS inacessível na URL: ");

        parent::__construct('link', false);
        $this->atributo('rel', 'stylesheet');
        $this->atributo('href', $this->arquivo);
        $this->atributo('integrity', $integridade);
        $this->atributo('crossorigin', 'anonymous');
    }

    public static function importar(string $arquivo, string $external): self{       
        return new self($arquivo, $external);
    }    
}