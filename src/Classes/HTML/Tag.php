<?php
namespace App\Classes\HTML;

abstract class Tag
{
    private array $atributos;
    private array $textos;
    protected array $classes;
    public function __construct(protected string $tag, protected bool $fechamento = false) {
        $this->classes = [];
    }

    public function atributo(string $atributo, string $valor): self {
        $this->atributos[$atributo] = $valor;
        return $this;
    }

    public function classe(string $classe): self {
        $this->classes[] = $classe;
        return $this;
    }

    public function texto(string $texto): self {
        if(!$this->fechamento) {
            throw new \Exception("Não é possível adicionar texto a uma tag sem fechamento.");
        }
        $this->textos[] = $texto;
        return $this;
    }

    public function append(Tag $tag): self {
        if(!$this->fechamento) {
            throw new \Exception("Não é possível adicionar uma tag a uma tag sem fechamento.");
        }
        $this->textos[] = $tag;
        return $this;
    }

    public function __toString(): string {
        $tag = '<' . $this->tag;
        if(!empty($this->atributos)) {
            foreach ($this->atributos as $atributo => $valor) {
                $tag .= ' ' . $atributo . '="' . $valor . '"';
            }
            if(!empty($this->classes)) {
                $tag .= ' class="' . implode(' ', $this->classes) . '"';
            }
            if (!$this->fechamento) {
                $tag .= ' />';
                return $tag;
            }
        }
        $tag .= ">\n";

        if(!empty($this->textos)) {
            foreach ($this->textos as $texto) {
                $tag .= $texto."\n";
            }
        }

        $tag .= '</' . $this->tag . '>';

        return $tag;
    }

    public function id(string $id): self {
        $this->atributo('id', $id);
        return $this;
    }
}