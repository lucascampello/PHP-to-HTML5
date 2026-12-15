<?php

require 'vendor/autoload.php';

use App\Classes\HTML\CSS;
use App\Classes\HTML\Images;
use App\Classes\Pagina;

$objPagina = new Pagina();

$objPagina->head->append(new CSS('resources/css/main.css'));
$objPagina->body->append(new Images('resources/images/logo.png', 'Logo da Empresa'));
echo $objPagina;
