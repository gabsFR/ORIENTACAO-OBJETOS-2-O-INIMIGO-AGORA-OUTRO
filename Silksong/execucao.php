
<?php
require_once("util/Conexao.php");
require_once("modelo/Skong.php");
require_once("modelo/Hknight.php");
require_once("dao/InsetoDAO.php");

do {
    echo "\n======= 🕷 Diario da Caçadora 🕷 =======\n";
    echo "1 - Registrar Inseto de Hallownest\n";
    echo "2 - Registrar Inseto de Fiarlongo\n";
    echo "3 - Listar Bestiario\n";
    echo "4 - Buscar Inseto \n";
    echo "5 - Excluir Inseto\n";
    echo "0 - Sair\n";

    $opcao = readline("");
    switch ($opcao) {
        case 1:
            $bug = new Hknight;
            $bug->setEspecie(readline("Qual sua espécie? "));
            $bug->setMoradia(readline("Onde a criatura vive? "));
            $bug->setNome("Qual o nome da criatura? ");
            $bug->setArmas(readline("A criatura possui uma arma? "));
            $bug->setAmuletos(readline("A criatura possui amuletos? "));
            $bug->setGeo(readline("Quantos Geo a criatura tem? "));
            $bug->setDublador(readline("Qual o dublador da criatura? "));
            break;
        
        default:
            echo "Opção Invalida.";
            break;
    }
} while ($opcao != 0);
