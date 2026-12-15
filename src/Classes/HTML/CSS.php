<?php

namespace App\Classes\HTML;

class CSS extends Tag{

    public function __construct(private string $arquivo = '')
    {
        if(!file_exists($arquivo)) {
            throw new \Exception("Arquivo CSS não encontrado: $arquivo");
        }

        parent::__construct('link', false);
        $this->atributo('rel', 'stylesheet');
        $this->atributo('href', $this->arquivo);
    }

}