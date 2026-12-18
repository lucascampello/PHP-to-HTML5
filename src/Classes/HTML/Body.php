<?php
namespace App\Classes\HTML;

use App\Enums\TCF;

final class Body extends Tag
{
    public function __construct() {
        parent::__construct(TCF::BODY);
    }

}