<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Recupera mensagem de erro
$mensagem = $_SESSION["mensagem"] ?? "";
$protocoloSenha = $_SESSION["protocoloSenha"] ?? "";
$tema = $_SESSION["tema"] ?? "";

unset($_SESSION["mensagem"]);
unset($_SESSION["protocoloSenha"]);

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
            <?= nl2br(htmlspecialchars($mensagem)) ?><br>
            <?php if (!empty($protocoloSenha)): ?>
                <strong><?= nl2br(htmlspecialchars($protocoloSenha)) ?></strong><br>
            <?php endif; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div> 
    <?php endif; ?>

    <div class="container">
        <div class="card p-4 my-3">
            <h2 class="text-center">Queremos ouvir você</h2>
            <form action="reclamacoes.php" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="Categoria" class="form-label">Categoria</label>
                    <select class="form-select" id="Categoria" name="Categoria" aria-label="Categoria">
                        <option value="Água">Água</option>
                        <option value="Educação">Educação</option>
                        <option value="Iluminação Pública">Iluminação pública</option>
                        <option value="Limpeza pública" selected>Limpeza pública</option>
                        <option value="Saúde">Saúde</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="Assunto" class="form-label">Assunto</label>
                    <input type="text" class="form-control" id="Assunto" aria-describedby="Assunto" name="Assunto">
                </div>
                
                <div class="mb-3">
                    <label for="Descrição" class="form-label">Descrição</label>
                    <textarea class="form-control" id="Descrição" rows="3" name="Descricao"></textarea>
                </div>

                <div class="mb-3">
                    <label for="Sugestão" class="form-label">Sugestão</label>
                    <textarea class="form-control" id="Sugestão" rows="3" name="Sugestao"></textarea>
                </div>
                
                <div class="mb-3">
                    <label for="Bairro" class="form-label">Bairro</label>
                    <input type="text" class="form-control" id="Bairro" aria-describedby="Bairro" name="Bairro">
                </div>

                <div class="mb-3">
                    <label for="Rua" class="form-label">Rua</label>
                    <input type="text" class="form-control" id="Rua" aria-describedby="Rua" name="Rua">
                </div>

                <div class="mb-3">
                    <label for="Complemento" class="form-label">Complemento</label>
                    <textarea class="form-control" id="Complemento" rows="3" name="Complemento"></textarea>
                </div>

                <div class="mb-3">
                    <label for="Foto" class="form-label">Foto</label>
                    <input class="form-control" type="file" id="Foto" aria-describedby="Foto" name="Foto" accept="image/*">
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="Tipo" id="Anônima" value="Anônima">
                    <label class="form-check-label" for="Anônima">
                        Reclamação Anônima
                    </label>
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="radio" name="Tipo" id="Identificada" value="Identificada" checked>
                    <label class="form-check-label" for="Identificada">
                        Reclamação Identificada
                    </label>
                </div>
                
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="Termos" required>
                    <label class="form-check-label" for="Termos">
                        Concordo com os Termos de Uso e a Política de Privacidade
                    </label>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="Veracidade" required>
                    <label class="form-check-label" for="Veracidade">
                        Confirmo que todas as informações registradas são verídicas.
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