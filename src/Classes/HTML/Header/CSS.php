<?php
namespace App\Classes\HTML\Header;

use App\Classes\HTML\Tag;
use App\Classes\Utils\Arquivo;

class CSS extends Tag{
    private function __construct(private string $arquivo = '') {
        Arquivo::existe($arquivo, "Arquivo CSS não encontrado: ");

        parent::__construct('link', false);
        $this->atributo('rel', 'stylesheet');
        $this->atributo('href', $this->arquivo);
    }

    public static function importar(string $arquivo = ''): static {
        return new static($arquivo);
    }
}