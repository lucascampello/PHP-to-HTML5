<?php
namespace App\Classes\Utils;

abstract class ArquivoExterno {
    public static function existe(string $arquivo, string $mensagem = 'Arquivo inacessível na URL: '): bool {
        $arquivoExterno = @get_headers($arquivo, true);
        if(!$arquivoExterno || strpos($arquivoExterno[0], '200') === false) {
            throw new \Exception($mensagem.$arquivo);
        }
        return true;
    }
}