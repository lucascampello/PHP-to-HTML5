<?php
namespace App\Classes\HTML;

use App\Enums\TCF;

final class HTML extends Tag
{
    public function __construct(string $lang = 'pt-br') {
        parent::__construct(TCF::HTML);
        $this->atributo('lang', $lang);
    }

    public function __toString(): string {
        $html = "<!DOCTYPE html>" . parent::__toString();
        return $html;
    }
}