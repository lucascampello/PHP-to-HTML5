<?php
namespace App\Classes\HTML;

final class HTML extends Tag
{
    public function __construct(string $lang = 'pt-br')
    {
        parent::__construct("html", true);
        $this->atributo('lang', $lang);
    }

    public function __toString(): string
    {
        $html = '<!DOCTYPE html>' . "\n";
        $html .= parent::__toString();
        return $html;
    }
}