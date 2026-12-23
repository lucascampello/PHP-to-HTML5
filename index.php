<?php
require 'vendor/autoload.php';

use App\Classes\HTML\Header\CSS;
use App\Classes\HTML\Header\CSSExterno;
use App\Classes\HTML\JSExterno;
use App\Classes\Pagina;
use App\Classes\HTML\Tag;
use App\Enums\TCF;

$objPagina = new Pagina("Teste de Título", "resources/imagens/logo.jpg");

$objPagina->head->append(CSS::importar('resources/css/main.css'));
$objPagina->head->append(CSSExterno::importar('https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css','sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ'));
$div = Tag::create(TCF::DIV)->classe("col-12")->id("cabecalho")
        ->append(Tag::create(TCF::P)
                        ->classe('paragrafo')->append("Feliz Natal!"));
$objPagina->body->append($div);
$objPagina->body->append(JSExterno::importar('https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js', 'sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+'));
echo $objPagina;