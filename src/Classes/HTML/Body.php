<?php

namespace App\Classes\HTML;

final class Body extends Tag
{
    
    public function __construct()
    {
        parent::__construct('body', true);
    }

}