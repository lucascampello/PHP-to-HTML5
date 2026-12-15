<?php

require 'vendor/autoload.php';

use App\Classes\HTML\CSS;
use App\Classes\HTML\Images;
use App\Classes\HTML\JS;
use App\Classes\Pagina;

$objPagina = new Pagina();

$objPagina->head->append(new CSS('resources/css/main.css'));
$objPagina->body->append(new Images('resources/imagens/logo.jpg', 'Lucas Campello'));
$objPagina->body->append(new JS('https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js', true));
echo $objPagina;
