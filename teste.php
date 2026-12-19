
<?php

// Recebendo os dados enviados pelo formulário
$nome = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';
$senha1 = $_POST['senha1'] ?? '';
$senha2 = $_POST['senha2'] ?? '';

// Validando as informações
$valido = (
    $nome === "Gabriel" &&
    $email === "gabriel@gmail.com" &&
    !empty($senha1) &&
    !empty($senha2) &&
    $senha1 === $senha2
);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Resultado do cadastro</title>

    <link rel="stylesheet" href="teste.css">
</head>

<body>

    <div class="container">

        <div class="card">

            <?php if ($valido): ?>

                <h1>Cadastro realizado!</h1>

                <p class="descricao">
                    Os dados foram validados com sucesso.
                </p>

                <div class="mensagem sucesso">
                    Usuário autenticado!
                </div>

                <table>

                    <tr>
                        <th>Nome</th>
                        <th>Email</th>
                    </tr>

                    <tr>
                        <td><?= htmlspecialchars($nome) ?></td>
                        <td><?= htmlspecialchars($email) ?></td>
                    </tr>

                </table>

            <?php else: ?>

                <h1>Falha na validação</h1>

                <div class="mensagem erro">
                    Usuário ou senha inválida!
                </div>

            <?php endif; ?>

            <a href="forms.php" class="voltar">
                Voltar ao formulário
            </a>

        </div>

    </div>

</body>
</html>
