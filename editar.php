<?php
include "conexao.php";

$erros = [];
$nome = "";
$email = "";
$nascimento = "";
$telefone = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST["nome"]);
    $email = trim($_POST["email"]);
    $nascimento = $_POST["nascimento"];
    $telefone = trim($_POST["telefone"]);

    if  ($nome == "") {
        $erros[] = "Informe o nome do aluno.";

    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $erros[] = "Informe um e-mail valido.";

    }
    
    if ($nascimento == ""|| $nascimento > date("Y-m-d")) {
        $erros[] = "Informe a data de nascimento valida.";
        
    }
    
    if ($telefone == "") {
        $erros[] = "Informe o telefone.";

    }
    
        if (empty($erros)) {
        $sql = "INSERT INTO alunos (nome, email, nascimento, telefone)
                VALUES (:nome, :email, :nascimento, :telefone)"; 
            $stmt = $conexao->prepare($sql);
            $stmt ->execute([
            ":nome" => $nome,
            ":email" => $email,
            ":nascimento" => $nascimento, 
            ":telefone" => $telefone, 
            ]);

            header ("Location: index.php?msg=cadastrado");
            exit;
        
    }
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar aluno</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Cadastrar aluno</h1>

        <?php if (!empty($erros)): ?>
            <div class="alerta erro">
                <?php foreach ($erros as $erro): ?>
                    <p><?= htmlspecialchars($erro) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="formulario">
            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($nome) ?>">

            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>">

            <label for="nascimento">Data de nascimento</label>
            <input type="date" id="nascimento" name="nascimento" value="<?= htmlspecialchars($nascimento) ?>">

            <label for="telefone">Telefone</label>
            <input type="text" id="telefone" name="telefone" value="<?= htmlspecialchars($telefone) ?>">

            <div class="botoes">
                <button type="submit" class="btn btn-salvar">Salvar</button>
                <a href="index.php" class="btn btn-voltar">Voltar</a>
            </div>
        </form>
    </div>
</body>
</html>


        
