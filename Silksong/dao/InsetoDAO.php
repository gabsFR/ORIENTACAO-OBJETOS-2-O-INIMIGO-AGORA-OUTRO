<?php

require_once("modelo/Inseto.php");
require_once("modelo/Skong.php");
require_once("modelo/Hknight.php");

class InsetoDAO
{
    public function inserir(Inseto $inseto)
    {
        //Persistir o objeto $inseto no banco de dados
        $sql = "INSERT INTO skong 
                    (reino, especie, moradia, nome, 
                    armas, ferramentas, amuletos, rosarios, geo, dublador)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        if ($inseto instanceof Skong) {
            $stm->execute(array(
                $inseto->pegarReino(),
                $inseto->getEspecie(),
                $inseto->getMoradia(),
                $inseto->getNome(),
                $inseto->getArmas(),
                $inseto->getFerramentas(),
                null,
                $inseto->getRosarios(),
                null,
                $inseto->getDublador()
            ));
        } else if ($inseto instanceof Hknight) {
            $stm->execute(array(
                $inseto->pegarReino(),
                $inseto->getEspecie(),
                $inseto->getMoradia(),
                $inseto->getNome(),
                $inseto->getArmas(),
                null,
                $inseto->getAmuletos(),
                null,
                $inseto->getGeo(),
                $inseto->getDublador()
            ));
        }
    }

    public function listar()
    {
        $sql = "SELECT * FROM skong";

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();
        $dados = $stm->fetchAll();

        $insetos = $this->mapear($dados);
        return $insetos;
    }

    private function mapear(array $dados): array
    {

        // print_r($dados);
        // die();
        
        $insetos = array();

        foreach ($dados as $d) {
            $reino = $d['reino'];

            $inseto = null;
            if ($reino == "H") {
                $inseto = new Hknight();
                $inseto->setAmuletos($d["amuletos"]);
                $inseto->setGeo($d["geo"]);
            } else if ($reino == "F") {
                $inseto = new Skong();
                $inseto->setFerramentas($d["ferramentas"]);
                $inseto->setRosarios($d["rosarios"]);
            } else {
                continue;
            }

            $inseto->setId($d["id"]);
            $inseto->setEspecie($d["especie"]);
            $inseto->setMoradia($d["moradia"]);
            $inseto->setNome($d["nome"]);
            $inseto->setArmas($d["especie"]);
            $inseto->setDublador($d["dublador"]);

            array_push($insetos, $inseto);
        }

        return $insetos;
    }
}
