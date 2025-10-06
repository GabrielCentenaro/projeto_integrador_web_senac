<?php
date_default_timezone_set('America/Sao_Paulo');

class Database {
    public $conexao; // deixei público para uso externo

    public function __construct(
        $host = "localhost",
        $usuario = "root",
        $senha = "",
        $base = "kal_el"
    ){
        $this->conexao = new mysqli($host, $usuario, $senha, $base);
        if ($this->conexao->connect_error) {
            die("Erro na conexão: " . $this->conexao->connect_error);
        }
    }

    public function query($sql){
        $resultado = $this->conexao->query($sql);
        if (!$resultado) {
            die("Erro na consulta SQL: " . $this->conexao->error);
        }
        return $resultado;
    }

    public function prepareAndExecute($sql, $tipos, ...$parametros) {
        $stmt = $this->conexao->prepare($sql);
        if (!$stmt) {
            die("Erro ao preparar a consulta: " . $this->conexao->error);
        }
        $stmt->bind_param($tipos, ...$parametros);
        $stmt->execute();
        return $stmt;
    }

    public function close() {
        if ($this->conexao) {
            $this->conexao->close();
        }
    }
}

// cria uma instância global
$db = new Database();
$conexao = $db->conexao; // mysqli puro para funções antigas
?>