<?php
namespace App\Classes\HTML;

use App\Classes\Utils\Arquivo;
use App\Classes\Utils\ArquivoExterno;
use App\Classes\Utils\TagImportavel;
use App\Classes\Utils\Integridade;

class JS extends Tag{

    private function __construct(private string $arquivo = '', bool $JSExterno = false ) {
        if($JSExterno) {
            ArquivoExterno::existe($arquivo,"Arquivo JavaScript inacessível na URL: ");
        }
        else {
            Arquivo::existe($arquivo,"Arquivo JavaScript não encontrado: ");
        }
        
        parent::__construct('script',true);
        $this->atributo('type', 'text/js');
        $this->atributo('src', $this->arquivo);
        if($JSExterno) {
            $integrity = Integridade::geraIntegridade($arquivo);
            $this->atributo('integrity', $integrity);
            $this->atributo('crossorigin', 'anonymous');
        }
    }

    public static function importar(string $arquivo = '', bool $external = false): self{
        if(!$external)
            return TagImportavel::importar($arquivo);
        
        return new self($arquivo, $external);
    }
}