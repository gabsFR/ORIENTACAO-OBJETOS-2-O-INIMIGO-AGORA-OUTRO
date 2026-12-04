<?php
require_once("Inseto.php");

class Hknight extends Inseto
{
    private string $reino;
    private string $amuletos;
    private int $geo;

    #[Override]
    public function pegarReino()
    {
        return "Hallownest";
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
        $dados .= "Amuletos: " . $this->amuletos . "\n";
        $dados .= "Geo: " . $this->geo . "\n";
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


    public function getAmuletos(): string
    {
        return $this->amuletos;
    }

    public function setAmuletos(string $amuletos): self
    {
        $this->amuletos = $amuletos;

        return $this;
    }

    public function getGeo(): int
    {
        return $this->geo;
    }

    public function setGeo(int $geo): self
    {
        $this->geo = $geo;

        return $this;
    }
}
