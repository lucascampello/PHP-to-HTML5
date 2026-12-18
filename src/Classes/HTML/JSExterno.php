<?php
namespace App\Classes\HTML;

use App\Classes\Utils\ArquivoExterno;
use App\Classes\Utils\Importar;
use App\Enums\TCF;

class JSExterno extends Tag{
    use Importar;

    private function __construct(private string $url, string $integridade ) {
        ArquivoExterno::existe($url,"Arquivo JavaScript inacessível na URL: ");
        
        parent::__construct(TCF::SCRIPT);
        $this->atributo('type', 'text/js');
        $this->atributo('src', $this->url);
        $this->atributo('integrity', $integridade);
        $this->atributo('crossorigin', 'anonymous');
    }   
}