<?php
namespace App\Classes\HTML;

use App\Classes\Utils\Arquivo;

class Images extends Tag {
    private function __construct(private string $arquivo, private string $alt = '') {
        Arquivo::existe($arquivo);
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

    public static function importar(string $arquivo, string $alt = ''): self {
        return new self($arquivo, $alt);
    }
}