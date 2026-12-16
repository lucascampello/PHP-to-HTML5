<?php

namespace App\Classes\Utils;

trait TagImportavel {
    public static function importar(string $arquivo = ''): static {
        return new static($arquivo);
    }
}