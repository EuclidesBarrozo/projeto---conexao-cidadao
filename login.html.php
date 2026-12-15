<?php
if (session_status() === PHP_SESSION_NONE) {
session_start();
}
// Recupera mensagem de erro
$mensagem = $_SESSION["mensagem"] ?? "";
$tema = $_SESSION["tema"] ?? "";

unset($_SESSION["mensagem"]);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <!-- links das bibliotecas e frameworks-->
   <?php require_once("head.php") ?>
</head>

<body class="d-flex flex-column min-vh-100">
    <!--menu de navegação do site-->
    <?php require_once("cabecalho.php") ?>

    <?php if (!empty($mensagem)): ?>
        <div class="alert alert-<?= $tema ?> alert-dismissible fade show">
            <?= htmlspecialchars($mensagem) ?>
    
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <div class="container">
        <div class="card p-4 my-3">
            <h2 class="text-center">Login</h2>
            <form action="login.php" method="POST">
                <div class="mb-3">
                    <label for="Email" class="form-label">E-mail</label>
                    <input type="email" class="form-control" id="Email" aria-describedby="Email" name="Email" required>
                </div>
                <div class="mb-3">
                    <label for="Senha" class="form-label">Senha</label>
                    <input type="password" class="form-control" id="Senha" aria-describedby="Senha" name="Senha" required>
                </div>
                <div class="mb-3">
                    <label for="TipoUsuario" class="form-label">Tipo de usuário</label>
                    <select class="form-select" id="TipoUsuario" name="TipoUsuario" aria-label="TipoUsuario">
                        <option value="Cidadao">Cidadão</option>
                        <option value="Servidor">Servidor</option>
                    </select>
                </div>

                <div class="text-center">
                    <a href="#">Esqueci minha senha</a>
                </div>
                <div class="text-center">
                    <a href="cadastrarUsuario.html.php">Cadastre-se</a>
                </div>
                
                <button type="submit" class="btn btn-primary">Enviar</button>
            </form>
        </div>

    </div>
<!-- Rodapé -->
<?php require_once("rodape.php") ?>
</body>
</html>