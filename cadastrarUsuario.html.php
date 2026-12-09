<!DOCTYPE html>
<html lang="pt-br">

<head>
    <!-- links das bibliotecas e frameworks-->
   <?php require_once("head.php") ?>
</head>

<body class="d-flex flex-column min-vh-100">
    <!--menu de navegação do site-->
    <?php require_once("cabecalho.php") ?>

    <div class="container">
        <div class="card p-4 my-3">
            <h2 class="text-center">Cadastre-se aqui</h2>
            <form action="cadastrarUsuario.php" method="POST">
                <div class="mb-3">
                    <label for="Nome" class="form-label">Nome</label>
                    <input type="text" class="form-control" id="Nome" aria-describedby="Nome" name="Nome" required>
                </div>
                <div class="mb-3">
                    <label for="CPF" class="form-label">CPF</label>
                    <input type="text" class="form-control" id="CPF" aria-describedby="CPF" name="CPF" required>
                </div>
                <div class="mb-3">
                    <label for="Email" class="form-label">E-mail</label>
                    <input type="email" class="form-control" id="Email" aria-describedby="Email" name="Email" required>
                </div>
                <div class="mb-3">
                    <label for="Senha" class="form-label">Senha</label>
                    <input type="password" class="form-control" id="Senha" aria-describedby="Senha" name="Senha" required>
                </div>
                <div class="mb-3">
                    <label for="ConfirmarSenha" class="form-label">Confirmar senha</label>
                    <input type="password" class="form-control" id="ConfirmarSenha" aria-describedby="Confirmar Senha" name="ConfirmarSenha" required>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="notificacao" name="Notificacao" value="1">
                    <label class="form-check-label" for="notificacao">
                        Concordo em receber notificações por e-mail.
                    </label>
                </div>
                
                <button type="submit" class="btn btn-primary">Enviar</button>
            </form>
        </div>

    </div>
<!-- Rodapé -->
<?php require_once("rodape.php") ?>
</body>
</html>