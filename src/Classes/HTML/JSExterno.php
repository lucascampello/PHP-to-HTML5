<?php
namespace App\Classes\HTML;

use App\Classes\Utils\ArquivoExterno;
use App\Classes\Utils\Importar;

class JSExterno extends Tag{
    use Importar;

    private function __construct(private string $url, string $integridade ) {
        ArquivoExterno::existe($url,"Arquivo JavaScript inacessível na URL: ");
        
        parent::__construct('script',true);
        $this->atributo('type', 'text/js');
        $this->atributo('src', $this->url);
        $this->atributo('integrity', $integridade);
        $this->atributo('crossorigin', 'anonymous');
    }   
}