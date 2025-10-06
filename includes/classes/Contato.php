<?php
class Contato {
    private $conexao;

    public function __construct($conexao) {
        $this->conexao = $conexao;
    }

    public function enviar($nome, $email, $filme, $descricao) {
        $stmt = $this->conexao->prepare("
            INSERT INTO contatos (nome, email, filme, descricao)
            VALUES (?, ?, ?, ?)
        ");
        if (!$stmt) {
            die("Erro no prepare: " . $this->conexao->error); 
        }

        $stmt->bind_param("ssss", $nome, $email, $filme, $descricao);
        return $stmt->execute();
    }
}
?>
