<?php
namespace App\Classes\HTML;

use App\Enums\TCF;
use App\Enums\TSF;

class Tag
{
    private array $atributos = [];
    private array $filhos = [];
    public function __construct(protected TCF|TSF $tag) {
    }

    public static function create(TCF|TSF $tag) : static {
        return new Tag($tag);
    }

    public function atributo(string $atributo, string|bool $valor = true): static {
        $this->atributos[$atributo] = $valor;
        return $this;
    }

    public function classe(string $classe): static {
        return $this->atributo("classe", $classe);
    }

    public function id(string $id): static {
        return $this->atributo('id', $id);
    }

    public function name(string $nome) : static {
        return $this->atributo("name", $nome);
    }

    public function append(string|tag $conteudo): static {
        if($this->tag instanceof TSF) {
            throw new \Exception("Não é possível adicionar texto a uma tag sem fechamento.");
        }
        $this->filhos[] = $conteudo;
        return $this;
    }

    private function getAtributos() : string {
        if(!empty($this->atributos)) {
            $atributos = [];
            foreach($this->atributos as $nome => $valor)  {
                if($valor === false) {
                    continue;
                }
                if($valor === true) {
                    $atributos[] = $nome;
                    continue;
                }
                $valorEscapado = htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
                $atributos[] = "{$nome}=\"$valorEscapado\"";
            }
            return ' '.implode(' ', $atributos);
        }
        else
            return '';
    }

    public function __toString(): string {
        $atributos = $this->getAtributos();
        if($this->tag instanceof TSF) {
            return "<{$this->tag->value}{$atributos} />\n";
        }

        // Se for uma tag com fechamento
        $conteudo = '';
        foreach ($this->filhos as $filho) {
            if($filho instanceof self) {
                $conteudo .= $filho;
            }
            else {
                $conteudo .=  htmlspecialchars($filho, ENT_QUOTES, 'UTF-8');
            }
        }

        return "\n<{$this->tag->value}{$atributos}>{$conteudo}</{$this->tag->value}>\n";
    }
}