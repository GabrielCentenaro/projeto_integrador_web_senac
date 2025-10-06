<?php
class Usuario {
    private $conexao;

    public function __construct($conexao) {
        $this->conexao = $conexao;
    }

    // Cadastrar novo usuário
    public function cadastrar($nome, $email, $senha) {
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
        $stmt = $this->conexao->prepare($sql);

        if ($stmt === false) {
            die("Erro no prepare: " . $this->conexao->error);
        }

        $stmt->bind_param("sss", $nome, $email, $senhaHash);

        if ($stmt->execute()) {
            return true;
        } else {
            die("Erro ao executar: " . $stmt->error);
        }
    }

    // Autenticar usuário
    
     public function autenticar($email, $senha) {
    $sql = "SELECT * FROM usuarios WHERE email=? LIMIT 1";
    $stmt = $this->conexao->prepare($sql);
    if (!$stmt) die("Erro no prepare: " . $this->conexao->error);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows == 0) return false;

    $user = $res->fetch_assoc();

    if (!password_verify($senha, $user['senha'])) return false;

    return $user;
}
}
?>
