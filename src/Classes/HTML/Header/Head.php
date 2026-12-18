<?php
namespace App\Classes\HTML\Header;

use App\Classes\HTML\Tag;
use App\Classes\Utils\Importar;
use App\Enums\TCF;

final class Head extends Tag {
    use Importar;
    public function __construct(string $titulo = '', string $icone = '') {
        parent::__construct(TCF::HEAD);
        if(!empty($titulo))
            $this->append(new Title($titulo));

        if(!empty($icone))
            $this->append(new Icon($icone));
    }  
}