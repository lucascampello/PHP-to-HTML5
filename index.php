<?php

require 'vendor/autoload.php';
use App\Classes\Pagina;

$objPage = new Pagina();

$objPage->body->classe('container');
echo $objPage;
