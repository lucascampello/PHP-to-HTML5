<?php
namespace App\Classes\Utils;

abstract class Arquivo {
    public static function existe(string $arquivo, string $mensagem = 'Arquivo não encontrado: '): bool {
        if(!file_exists($arquivo))
            throw new \Exception($mensagem.$arquivo);

        return true;
    }
}