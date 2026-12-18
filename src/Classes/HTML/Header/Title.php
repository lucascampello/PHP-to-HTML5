<?php
namespace App\Classes\HTML\Header;

use App\Classes\HTML\Tag;
use App\Enums\TCF;

class Title extends Tag {
    public function __construct(private string $titulo) {
        parent::__construct(TCF::TITLE);
        $this->append($titulo);
    }
}