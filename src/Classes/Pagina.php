<?php
namespace App\Classes;

use App\Classes\HTML\Body;
use App\Classes\HTML\Header\Head;
use App\Classes\HTML\HTML;
use App\Classes\HTML\Tag;
use App\Enums\TCF;
use App\Enums\TSF;

class Pagina {
    public HTML $html;
    public Head $head; 
    public Tag $body;
    public function __construct(private string $titutlo = '', private string $icone = '') {    
        $this->html = new HTML();
        $this->head = new Head($this->titutlo, $this->icone);
        $this->body = Tag::create(TCF::BODY)->append(Tag::create(TSF::BR));
        $this->html->append($this->head);
        $this->html->append($this->body);
    }

    public function __toString(): string {
        return $this->html;
    }
}
