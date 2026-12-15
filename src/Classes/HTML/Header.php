<?php

namespace App\Classes\HTML;

final class Header extends Tag
{
    
    public function __construct()
    {
        parent::__construct('header', true);
    }

}