<?php

namespace App\Classes\HTML;

class Images extends Tag {
    public function __construct(private string $arquivo, private string $alt = '') {
        if(!file_exists($arquivo)) {
            throw new \Exception("Arquivo de Imagen não encontrado: $arquivo");
        }
        parent::__construct('img', false);
    }

    public function __toString(): string {
        $tag = '<img src="' . $this->arquivo . '" alt="' . $this->alt . '"';
        if(!empty($this->classes)) {
            $tag .= ' class="' . implode(' ', $this->classes) . '"';
        }
         $tag .= ' />';
        return $tag;
    }
}