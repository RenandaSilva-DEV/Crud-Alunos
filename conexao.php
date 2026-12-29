<?php 
// Dados de conexão com o banco 
$servidor = "localhost";
$banco = "nassau11";
$usuario = "root";
$senha = "";

// Criando a conexão
$conexao = new PDO(
    "mysql:host=$servidor;dbname=$banco;charset=utf8",
    $usuario,
    $senha
);

?>