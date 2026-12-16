<?php
namespace App\Classes\HTML;

use App\Classes\Utils\Arquivo;
use App\Classes\Utils\ArquivoExterno;
use App\Classes\Utils\TagImportavel;

class JS extends Tag{

    private function __construct(private string $arquivo = '', bool $external = false ) {
        if($external) {
            ArquivoExterno::existe($arquivo,"Arquivo JavaScript inacessível na URL: ");
        }
        else {
            Arquivo::existe($arquivo,"Arquivo JavaScript não encontrado: ");
        }
        
        parent::__construct('script',true);
        $this->atributo('type', 'text/js');
        $this->atributo('src', $this->arquivo);
    }

    public static function importar(string $arquivo = '', bool $external = false): self{
        if(!$external)
            return TagImportavel::importar($arquivo);
        
        return new self($arquivo, $external);
    }
}