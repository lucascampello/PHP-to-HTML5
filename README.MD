# PHP-to-HTML5

Biblioteca em PHP orientada a objetos para criação programática de páginas e elementos HTML5 a partir de classes e enums.

## Requisitos

- **PHP:** `8.5.x` ou superior
- **Composer:** `2.9.5.1` ou superior

## Instalação

Clone o repositório e instale as dependências via Composer:

```bash
git clone [https://github.com/lucascampello/PHP-to-HTML5.git](https://github.com/lucascampello/PHP-to-HTML5.git)
cd PHP-to-HTML5
composer install
```

Para utilizar em outro projeto após a publicação no Packagist (ou configurando o repositório VCS no seu `composer.json`):

```bash
composer require lucascampello/php-to-html5
```

> **Nota:** verifique se o nome do pacote acima corresponde ao campo `"name"` definido no seu `composer.json`.

## Estrutura do Projeto

```text
├── Classes/
│   ├── Pagina.php
│   ├── HTML/
│   │   ├── Body.php
│   │   ├── HTML.php
│   │   ├── Img.php
│   │   ├── JS.php
│   │   ├── JSExterno.php
│   │   ├── Tag.php
│   │   └── Header/
│   │       ├── CSS.php
│   │       ├── CSSExterno.php
│   │       ├── Head.php
│   │       ├── Icon.php
│   │       └── Title.php
│   └── Utils/
│       ├── Arquivo.php
│       ├── ArquivoExterno.php
│       └── Importar.php
└── Enums/
    ├── TCF.php
    └── TSF.php
```

### Principais Componentes

- **`Classes/Pagina.php`**: classe responsável pela montagem/estrutura geral da página.
- **`Classes/HTML/`**: classes para representação de tags e elementos HTML (`HTML`, `Body`, `Tag`, `Img`, `JS`, `JSExterno`).
- **`Classes/HTML/Header/`**: elementos voltados ao cabeçalho do documento (`Head`, `Title`, `Icon`, `CSS`, `CSSExterno`).
- **`Classes/Utils/`**: utilitários para manipulação e importação de arquivos locais e externos (`Arquivo`, `ArquivoExterno`, `Importar`).
- **`Enums/`**: enumerações tipadas para suporte às classes do projeto (`TCF`, `TSF`).

## Uso Básico

Inclua o autoloader do Composer no seu script PHP:

```php
<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Classes\HTML\Header\CSS;
use App\Classes\HTML\Header\CSSExterno;
use App\Classes\HTML\JSExterno;
use App\Classes\Pagina;
use App\Classes\HTML\Tag;
use App\Enums\TCF;

// LOGO e ICONE
$objPagina = new Pagina("Teste de Título", "resources/imagens/logo.jpg");

// Uso de CSS Interno e Externo (com validação do link e integrity)
$objPagina->head->append(CSS::importar('resources/css/main.css'));
$objPagina->head->append(CSSExterno::importar('https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css','sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ'));

// Criação de uma DIV Inicial
$divGeral = Tag::create(TCF::DIV)->classe("container bg")->id("tela");

// Adição a DIV no corpo da página 
$objPagina->body->append($divGeral);

// Adição de Javascript externo (com validação do link e integrity)
$objPagina->body->append(JSExterno::importar('https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js', 'sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+'));```
```

## Contribuição

1. Faça um fork do projeto.
2. Crie uma branch para sua melhoria (`git checkout -b feat/minha-melhoria`).
3. Faça commit das alterações (`git commit -m "feat: descreve a melhoria"`).
4. Envie para o seu fork (`git push origin feat/minha-melhoria`).
5. Abra um Pull Request.

## Licença

Este projeto utiliza a licença MIT, ficando livre o uso e modificação sem aviso prévio do autor.
