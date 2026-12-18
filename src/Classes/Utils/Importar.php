<?php

namespace App\Classes\Utils;

trait Importar {
    public static function importar(string ...$dados): static {
        return new static(...$dados);
    }
}