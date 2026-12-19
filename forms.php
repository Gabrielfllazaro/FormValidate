
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Formulário de Cadastro</title>

    <link rel="stylesheet" href="forms.css">
</head>

<body>

    <div class="container">

        <h1>Formulário</h1>

        <div class="card">

            <form action="teste.php" method="post">

                <div class="form-group">

                    <div class="campo">
                        <label for="nome">Nome:</label>
                        <input
                            type="text"
                            id="nome"
                            name="nome"
                            placeholder="Digite seu nome"
                            required
                        >
                    </div>

                    <div class="campo">
                        <label for="email">E-mail:</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Digite seu e-mail"
                            required
                        >
                    </div>

                    <div class="campo">
                        <label for="senha1">Senha:</label>
                        <input
                            type="password"
                            id="senha1"
                            name="senha1"
                            placeholder="Digite sua senha"
                            required
                        >
                    </div>

                    <div class="campo">
                        <label for="senha2">Confirmar senha:</label>
                        <input
                            type="password"
                            id="senha2"
                            name="senha2"
                            placeholder="Confirme sua senha"
                            required
                        >
                    </div>

                    <button type="submit">Cadastrar</button>

                </div>

            </form>

        </div>

    </div>

</body>
</html>
