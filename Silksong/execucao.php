
<?php
require_once("util/Conexao.php");
require_once("modelo/Skong.php");
require_once("modelo/Hknight.php");
require_once("dao/InsetoDAO.php");

$insetoDAO = new InsetoDAO();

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
            $bugHk = new Hknight;
            $bugHk->setEspecie(readline("Qual sua espécie? "));
            $bugHk->setMoradia(readline("Onde a criatura vive? "));
            $bugHk->setNome(readline("Qual o nome da criatura? "));
            $bugHk->setArmas(readline("A criatura possui uma arma? "));
            $bugHk->setAmuletos(readline("A criatura possui amuletos? "));
            $bugHk->setGeo(readline("Quantos Geo a criatura tem? "));
            $bugHk->setDublador(readline("Qual o dublador da criatura? "));

            $insetoDAO->inserir($bugHk);
            break;

        case 3:
            $bugs = $insetoDAO->listar();
            foreach ($bugs as $b) {
                echo $b->getNome() . "\n";
            }
            break;

        default:
            echo "Opção Invalida.";
            break;
    }
} while ($opcao != 0);
