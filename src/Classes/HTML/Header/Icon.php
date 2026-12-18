<?php
namespace App\Classes\HTML\Header;

use App\Classes\HTML\Tag;
use App\Classes\Utils\Arquivo;
use App\Classes\Utils\Importar;
use App\Enums\TSF;

class Icon extends Tag
{
    use Importar;
    public function __construct(private string $arquivo) {
        Arquivo::existe($arquivo, "Arquivo CSS não encontrado: ");

        parent::__construct(TSF::LINK);
        $this->atributo('rel', 'icon');
        $this->atributo('type', 'image/x-icon');
        $this->atributo('href', $this->arquivo);
    }
}