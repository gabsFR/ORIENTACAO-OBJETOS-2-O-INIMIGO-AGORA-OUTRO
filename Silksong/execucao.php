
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
    echo "4 - Buscar Inseto\n";
    echo "5 - Excluir Inseto\n";
    echo "6 - Limpar Diario\n";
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

        case 2:
            $bugSg = new Skong;
            $bugSg->setEspecie(readline("Qual sua espécie? "));
            $bugSg->setMoradia(readline("Onde a criatura vive? "));
            $bugSg->setNome(readline("Qual o nome da criatura? "));
            $bugSg->setArmas(readline("A criatura possui uma arma? "));
            $bugSg->setFerramentas(readline("A criatura possui ferramentas? "));
            $bugSg->setRosarios(readline("Quantos Rosarios a criatura tem? "));
            $bugSg->setDublador(readline("Qual o dublador da criatura? "));

            $insetoDAO->inserir($bugSg);
            break;

        case 3:
            $bugs = $insetoDAO->listar();
            foreach ($bugs as $b) {
                echo $b . "\n";
            }
            break;

        case 4:
            $id = readline("Qual o ID da criatura? ");
            $bugs = $insetoDAO->buscarID($id);
            if ($bugs != null)
                echo $bugs . "\n";
            else
                echo "Criatura não encontrada\n";
            break;

        case 5:
            $id = readline("Qual o ID da criatura que deseja deletar? ");
            $bug = $insetoDAO->buscarID($id);
            if ($bug != null){
                $bug = $insetoDAO->deletar($id);
                echo "Criatura deletada.\n";
            }
            else
                echo "Criatura não encontrada\n";
            break;

        case 6:
            echo "\033[H\033[J";
            break;

        case 0:
            echo "Fechando Diario...\n";
            break;

        default:
            echo "Opção Invalida.";
            break;
    }
} while ($opcao != 0);
