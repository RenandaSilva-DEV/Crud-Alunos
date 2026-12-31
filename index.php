<?php
include "conexao.php";

$sql = "SELECT * FROM alunos ORDER BY id DESC";
$alunos = $conexao->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alunos cadastrados</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Alunos cadastrados</h1>

        <?php if (isset($_GET["msg"])&& $_GET["msg"] == "cadastrado"): ?>
            <div class="alerta sucesso">Aluno cadastrado com sucesso!</div>
        <?php endif; ?>

        <a href="cadastra.php" class="btn btn-salvar">novo aluno</a>
            
        <?php foreach ($alunos as $aluno): ?>
            <div class="card-aluno">
                <p><strong>NOME:</strong> <?= htmlspecialchars($aluno["nome"]) ?></p>
                <p><strong>E-mail:</strong> <?= htmlspecialchars($aluno["email"]) ?></p>
               <p><strong>Nascimento:</strong> <?= date("d/m/Y", strtotime($aluno["nascimento"])) ?></p>
                <p><strong>Telefone:</strong> <?= htmlspecialchars($aluno["telefone"]) ?></p>

                <div class="botoes">
                    <a href="editar.php?id=<?= $aluno["id"] ?>" class="btn btn-voltar">Editar</a>

                    <form method="POST" action="excluir.php" onsubmit="return confirm('Deseja excluir  este aluno?')">
                         <input type="hidden" name="id" value="<?= $aluno["id"] ?>">
                         <button type="submit" class="btn btn-excluir">Excluir</button>
        </form>
        </div>
        </div>
       <?php endforeach; ?>
        </div>
        </body>
        </html>


                
