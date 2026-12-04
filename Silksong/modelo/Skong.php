<?php
require_once("Inseto.php");

class Skong extends Inseto
{
    private string $reino;
    private string $ferramentas;
    private int $rosarios;


    #[Override]
    public function pegarReino()
    {
        return "Fiarlongo";
    }

    #[Override]
    public function __toString()
    {
        $dados = "⊰ " . $this->nome . " ⊱\n";
        $dados .= "ID: " . $this->id . "\n";
        $dados .= "Especie: " . $this->especie . "\n";
        $dados .= "Reino: " . $this->pegarReino() . "\n";
        $dados .= "Moradia: " . $this->moradia . "\n";
        $dados .= "Armas: " . $this->armas . "\n";
        $dados .= "Ferramentas: " . $this->ferramentas . "\n";
        $dados .= "Rosarios: " . $this->rosarios . "\n";
        $dados .= "Dublador: " . $this->dublador . "\n";

        return $dados;
    }


    public function getReino(): string
    {
        return $this->reino;
    }

    public function setReino(string $reino): self
    {
        $this->reino = $reino;

        return $this;
    }


    public function getFerramentas(): string
    {
        return $this->ferramentas;
    }

    public function setFerramentas(string $ferramentas): self
    {
        $this->ferramentas = $ferramentas;

        return $this;
    }

    public function getRosarios(): int
    {
        return $this->rosarios;
    }

    public function setRosarios(int $rosarios): self
    {
        $this->rosarios = $rosarios;

        return $this;
    }
}
