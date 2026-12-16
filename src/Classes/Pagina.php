<?php
namespace App\Classes;

use App\Classes\HTML\Body;
use App\Classes\HTML\Header\Header;
use App\Classes\HTML\HTML;

class Pagina {
    public HTML $html;
    public Header $head; 
    public Body $body;
    public function __construct(private string $titutlo = '', private string $icone = '') {    
        $this->html = new HTML();
        $this->head = new Header($this->titutlo, $this->icone);
        $this->body = new Body();
        $this->html->append($this->head);
        $this->html->append($this->body);
    }

    public function __toString(): string {
        return $this->html;
    }
}
