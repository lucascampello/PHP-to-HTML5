<?php
namespace App\Classes\HTML\Header;

use App\Classes\HTML\Tag;
use App\Classes\Utils\Arquivo;
use App\Classes\Utils\Importar;
use App\Enums\TSF;

class CSS extends Tag{
    use Importar;
    private function __construct(private string $arquivo = '') {
        Arquivo::existe($arquivo, "Arquivo CSS não encontrado: ");

        parent::__construct(TSF::LINK);
        $this->atributo('rel', 'stylesheet');
        $this->atributo('href', $this->arquivo);
    }      
}