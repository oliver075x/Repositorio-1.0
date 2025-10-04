<?php

class conectar{
    private $servidor = "localhost";
    private $user = "root";
    private $password = "";
    private $bd = "db_poo";

    public function conexao(){

        $conexao = new mysqli($this->servidor, $this->user, $this->password, $this->bd);

        if($conexao->connect_error){
            die("Erro na conexão: " . $conexao->connect_error);
        }


        return $conexao;

    }
}

?>