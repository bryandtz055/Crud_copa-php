<?php
require_once './models/Selecao.php';
require_once './config/Database.php';
require_once './models/Jogador.php';

class SelecaoController {
    private $db;
    private $selecao;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();

        $this->selecao = new Selecao($this->db);
    }

    
    public function index() {
        $selecoes = $this->selecao->read();

        
        $totalSelecoes = $this->selecao->totalSelecoes();
        $totalTitulos = $this->selecao->totalTitulos();
        $grupos = $this->selecao->selecoesPorGrupo();

        require_once './views/lista.php';
    }

    
    public function salvar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $dados = [
                'nome' => htmlspecialchars(trim($_POST['nome']), ENT_QUOTES, 'UTF-8'),
                'grupo' => htmlspecialchars(trim($_POST['grupo']), ENT_QUOTES, 'UTF-8'),
                'titulos' => htmlspecialchars(trim($_POST['titulos']), ENT_QUOTES, 'UTF-8'),
            ];

            if (empty($dados['nome']) || empty($dados['grupo'])) {
                header("Location: index.php?status=erro&msg=Preencha todos os campos");
                exit;
            }

            if ($this->selecao->create($dados)) {
                header("Location: index.php?status=sucesso");
                exit;
            } else {
                header("Location: index.php?status=erro&msg=Erro ao salvar");
                exit;
            }
        }
    }

    
    public function criar() {
        require_once './views/create.php';
    }

    public function editar($id) {
        $selecao = $this->selecao->readOne($id);

        if ($selecao) {
            require_once './views/edit.php';
        } else {
            header("Location: index.php?status=erro&msg=Seleção não encontrada");
        }
    }

    public function atualizarDados() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = [
                'id' => (int) $_POST['id'],
                'nome' => htmlspecialchars(trim($_POST['nome']), ENT_QUOTES, 'UTF-8'),
                'grupo' => htmlspecialchars(trim($_POST['grupo']), ENT_QUOTES, 'UTF-8'),
                'titulos' => htmlspecialchars(trim($_POST['titulos']), ENT_QUOTES, 'UTF-8'),
            ];

            if ($this->selecao->update($dados)) {
                header("Location: index.php?status=sucesso&msg=Atualizado!");
            } else {
                header("Location: index.php?status=erro&msg=Erro ao atualizar");
            }
        }
    }

    public function deletar($id) {
        if ($this->selecao->delete($id)) {
            header("Location: index.php?status=sucesso&msg=Excluído!");
        } else {
            header("Location: index.php?status=erro&msg=Erro ao excluir");
        }
    }

    

    public function verElenco($id) {
        $jogador = new Jogador($this->db);
        $jogadores = $jogador->listarPorSelecao($id);

        require_once './views/jogadores.php';
    }

    public function salvarJogador() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $jogador = new Jogador($this->db);

            $jogador->criar(
                htmlspecialchars($_POST['nome']),
                htmlspecialchars($_POST['posicao']),
                (int) $_POST['numero'],
                (int) $_POST['selecao_id']
            );

            header("Location: index.php?action=verElenco&id=" . $_POST['selecao_id']);
        }
    }
}
?>