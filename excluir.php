<?php

include "conexao.php";

//Recebendo o id enviado pelo o formulário
$id = $_POST["id"];

// Criando o comando para excluir
$sql = "DELETE FROM alunos where id = ?";

// preparando o comando
$comando = $conexao->prepare($sql);

//Execultando a exxclusão
$comando->execute([$id]);

// voltando para a página ivicial
header("location: index.php");
exit;

?>
