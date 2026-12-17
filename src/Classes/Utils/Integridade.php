<?php

namespace App\Classes\Utils;

trait Integridade {
    public static function geraIntegridade(string $arquivo): bool|string {
        $hash = @file_get_contents($arquivo);
        if($hash === false) {
            return false;
        }

        $hash384 = hash('sha384', $hash, true);
        return 'sha384-' . base64_encode($hash384);
    }
}