<?php
namespace App\Classes\HTML\Header;

use App\Classes\HTML\Tag;

class Title extends Tag {
    public function __construct(private string $titulo = '') {
        parent::__construct('title', true);
        $this->texto($titulo);
    }
}