<?php
require 'vendor/autoload.php';

use App\Classes\HTML\Header\CSS;
use App\Classes\HTML\JS;
use App\Classes\Pagina;

$objPagina = new Pagina("Teste de Título", "resources/imagens/logo.jpg");

$objPagina->head->append(CSS::importar('https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css', true));
$objPagina->body->append(JS::importar('https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js', true));
echo $objPagina;
