<?php

namespace App\Classes;

use App\Classes\HTML\Body;
use App\Classes\HTML\Header;
use App\Classes\HTML\HTML;

class Pagina {
    public function __construct(
        public HTML $html = new HTML(), 
        public Header $head = new Header(), 
        public Body $body = new Body())
    {    
        $this->html->append($this->head);
        $this->html->append($this->body);
    }

    public function __toString(): string {
        return $this->html;
    }
}
