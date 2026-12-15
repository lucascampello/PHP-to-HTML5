<?php

namespace App\Classes\HTML;

abstract class Tag
{
    private array $atributos;
    private array $textos;
    protected array $classes;
    public function __construct(protected string $tag, protected bool $fechamento = false)
    {
        $this->classes = [];
    }

    public function atributo(string $atributo, string $valor): void
    {
        $this->atributos[$atributo] = $valor;
    }

    public function classe(string $classe): void
    {
        $this->classes[] = $classe;
    }

    public function texto(string $texto): void
    {
        if(!$this->fechamento) {
            throw new \Exception("Não é possível adicionar texto a uma tag sem fechamento.");
        }
        $this->textos[] = $texto;
    }

    public function append(Tag $tag): void
    {
        if(!$this->fechamento) {
            throw new \Exception("Não é possível adicionar uma tag a uma tag sem fechamento.");
        }
        $this->textos[] = $tag;
    }

    public function __toString(): string
    {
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

    public function id(string $id): void
    {
        $this->atributo('id', $id);
    }


}