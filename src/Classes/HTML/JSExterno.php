<?php
namespace App\Classes\HTML;

use App\Classes\Utils\ArquivoExterno;

class JSExterno extends Tag{

    private function __construct(private string $url, string $integridade ) {
        ArquivoExterno::existe($url,"Arquivo JavaScript inacessível na URL: ");
        
        parent::__construct('script',true);
        $this->atributo('type', 'text/js');
        $this->atributo('src', $this->url);
        $this->atributo('integrity', $integridade);
        $this->atributo('crossorigin', 'anonymous');
    }

    public static function importar(string $arquivo, string $integridade): self{       
        return new self($arquivo, $integridade);
    }
}