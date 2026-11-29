<?php
require_once("Inseto.php");

class Skong extends Inseto{
    private string $reino;
    private string $ferramentas;
    private int $rosarios;


    #[Override]
    public function pegarReino()
    {
        return "F";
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
