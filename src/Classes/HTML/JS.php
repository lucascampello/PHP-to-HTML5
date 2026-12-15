<?php

namespace App\Classes\HTML;

class JS extends Tag{

    public function __construct(private string $arquivo = '', bool $external = false )
    {
        if($external)  {
            $js = @get_headers($arquivo, true);
            if(!$js || strpos($js[0], '200') === false) {
                throw new \Exception("Arquivo Java Scriopt não encontrado no endereço: $arquivo");
            }
        }

        if(!$external && !file_exists($arquivo)) {
            throw new \Exception("Arquivo Java Scriopt não encontrado: $arquivo");
        }

        parent::__construct('script',true);
        $this->atributo('type', 'text/js');
        $this->atributo('src', $this->arquivo);
    }

    

}