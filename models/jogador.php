<?php

class Jogador {
    private $conn;
    private $table = "jogadores";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function listarPorSelecao($selecao_id) {
        $query = "SELECT * FROM " . $this->table . " WHERE selecao_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$selecao_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function existeJogador($nome, $selecao_id) {
        $sql = "SELECT COUNT(*) FROM jogadores WHERE nome = ? AND selecao_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$nome, $selecao_id]);
        return $stmt->fetchColumn() > 0;
    }
    public function criar($nome, $posicao, $numero, $selecao_id) {

        if ($this->existeJogador($nome, $selecao_id)) {
            echo "❌ Jogador já existe nessa seleção!";
            return false;
        }
        $sql = "INSERT INTO jogadores (nome, posicao, numero, selecao_id)
                VALUES (?, ?, ?, ?)";
    
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$nome, $posicao, $numero, $selecao_id]);
    }
}