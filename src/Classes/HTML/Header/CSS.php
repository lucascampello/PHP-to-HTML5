<?php
namespace App\Classes\HTML\Header;

use App\Classes\HTML\Tag;
use App\Classes\Utils\Arquivo;
use App\Classes\Utils\ArquivoExterno;
use App\Classes\Utils\TagImportavel;
use App\Classes\Utils\Integridade;

class CSS extends Tag{
    private function __construct(private string $arquivo = '', bool $CSSExterno = false) {
        if($CSSExterno) {
            ArquivoExterno::existe($arquivo,"Arquivo CSS inacessível na URL: ");
        }
        else {
            Arquivo::existe($arquivo, "Arquivo CSS não encontrado: ");
        }

        parent::__construct('link', false);
        $this->atributo('rel', 'stylesheet');
        $this->atributo('href', $this->arquivo);
        if($CSSExterno) {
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