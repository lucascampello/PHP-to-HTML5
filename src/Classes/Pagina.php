<?php
namespace App\Classes;

use App\Classes\HTML\Body;
use App\Classes\HTML\Header\Head;
use App\Classes\HTML\HTML;

class Pagina {
    public HTML $html;
    public Head $head; 
    public Body $body;
    public function __construct(private string $titutlo = '', private string $icone = '') {    
        $this->html = new HTML();
        $this->head = new Head($this->titutlo, $this->icone);
        $this->body = new Body();
        $this->html->append($this->head);
        $this->html->append($this->body);
    }

    public function __toString(): string {
        return $this->html;
    }
}
