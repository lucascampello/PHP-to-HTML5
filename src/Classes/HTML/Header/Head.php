<?php
namespace App\Classes\HTML\Header;

use App\Classes\HTML\Tag;

final class Head extends Tag
{
    public function __construct(string $titulo = '', string $icone = '') {
        parent::__construct('head', true);
        if(!empty($titulo))
            $this->append(new Title($titulo));

        if(!empty($icone))
            $this->append(new Icon($icone));
    }

    public static function importar(string $arquivo = ''): self {
        return new self($arquivo);
    }
}