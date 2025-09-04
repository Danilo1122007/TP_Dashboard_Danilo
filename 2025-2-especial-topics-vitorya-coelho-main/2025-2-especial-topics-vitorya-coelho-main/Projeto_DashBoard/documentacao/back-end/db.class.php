<?php

class db {

    private $host = "localhost";
    private $user = "root";
    private $password = "";
    private $port = "3306";
    private $dbname = "miguelde_oficina3";
    private $table_name;
    private $conn;

    public function __construct($table_name){
        $this->table_name = $table_name;
        $this->conn = $this->criarConexao();
    }

    private function criarConexao(){
        try{
            $conn = new PDO(
                "mysql:host=$this->host;dbname=$this->dbname;charset=utf8",
                $this->user,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"
                ]
            );
            return $conn;
        } catch(PDOException $e){
            echo "Erro: " . $e->getMessage();
            exit;
        }
    }

    // Método para expor a conexão (útil para funções externas)
    public function getConn(){
        return $this->conn;
    }

    public function all(){
        $conn = $this->conn;
        $sql = "SELECT * FROM $this->table_name";
        $st = $conn->prepare($sql);
        $st->execute();
        return $st->fetchAll(PDO::FETCH_CLASS);
    }

    public function search($post) {
        $campo = isset($post['tipo']) ? $post['tipo'] : '';
        $valor = isset($post['valor']) ? $post['valor'] : '';

        if (empty($campo) || empty($valor)) {
            return []; // ou lance uma exceção se quiser tratar isso
        }

        $conn = $this->conn;

        if ($campo === 'bairro') {
            $sql = "SELECT imovel.* FROM imovel 
                    JOIN bairro ON imovel.idBairro = bairro.id
                    WHERE bairro.nome LIKE :valor";
        } else {
            $sql = "SELECT * FROM {$this->table_name} WHERE {$campo} LIKE :valor";
        }

        $stmt = $conn->prepare($sql);
        $stmt->execute(['valor' => "%$valor%"]);

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function where($conditions) {
        $conn = $this->conn;
        $sql = "SELECT * FROM $this->table_name WHERE ";
        $clauses = [];
        $values = [];

        foreach ($conditions as $column => $value) {
            $clauses[] = "$column = ?";
            $values[] = $value;
        }

        $sql .= implode(' AND ', $clauses);

        $st = $conn->prepare($sql);
        $st->execute($values);

        return $st->fetchAll(PDO::FETCH_CLASS);
    }
}