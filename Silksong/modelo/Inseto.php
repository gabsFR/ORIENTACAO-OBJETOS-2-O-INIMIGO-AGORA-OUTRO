<?php

abstract class Inseto
{
    protected int $id;
    protected string $nome;
    protected string $especie;
    protected string $moradia;
    protected string $armas;
    protected string $dublador;

    abstract function pegarReino();
    abstract function __toString();

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): self
    {
        $this->id = $id;

        return $this;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function setNome(string $nome): self
    {
        $this->nome = $nome;

        return $this;
    }

    public function getEspecie(): string
    {
        return $this->especie;
    }

    public function setEspecie(string $especie): self
    {
        $this->especie = $especie;

        return $this;
    }

    public function getMoradia(): string
    {
        return $this->moradia;
    }

    public function setMoradia(string $moradia): self
    {
        $this->moradia = $moradia;

        return $this;
    }

    public function getArmas(): string
    {
        return $this->armas;
    }

    public function setArmas(string $armas): self
    {
        $this->armas = $armas;

        return $this;
    }

    public function getDublador(): string
    {
        return $this->dublador;
    }

    public function setDublador(string $dublador): self
    {
        $this->dublador = $dublador;

        return $this;
    }
}
