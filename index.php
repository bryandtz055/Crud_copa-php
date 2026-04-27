<?php

require_once "./controllers/SelecaoController.php";

$app = new SelecaoController();

$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($action === 'atualizar') {
        $app->atualizarDados();

    } elseif ($action === 'salvarJogador') {
        $app->salvarJogador();

    } else {
        $app->salvar();
    }

} else {

    switch ($action) {

        case 'criar':
            $app->criar(); 
            break;

        case 'editar':
            $app->editar($id);
            break;

        case 'deletar':
            $app->deletar($id);
            break;

        case 'verElenco': 
            $app->verElenco($id);
            break;

        default:
            $app->index();
            break;
    }
}
?>