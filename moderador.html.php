<?php
//PESQUISAR TODAS AS RECLAMAÇÕES
//conexao com banco de dados
require_once("conexao.php");
//pesquisar as reclamações
$sql = "SELECT * FROM tb_reclamacoesa";

$comando = $conn->prepare($sql);
$comando->execute();
$reclamacoes = $comando->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <!-- links das bibliotecas e frameworks-->
    <?php require_once("head.php"); ?>
</head>

<body class="d-flex flex-column min-vh-100">
    <!--menu de navegação do site-->
    <?php require_once("cabecalho.php"); ?>

    

    <div class="container">
        <div class="row d-flex justify-content-around">
            <div class="card p-3 mt-3">
                <div class="card-body">
                <h3 class="card-title text-success mb-3">Solicitações</h3>
                    <table class="table">
                        <thead>
                            <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Categoria</th>  
                            <th scope="col">Assunto</th>
                            <th scope="col">Status</th>
                            <th scope="col">Acompanhar</th>
                            </tr>
                        </thead>
                        <tbody>
                             <?php foreach($reclamacoes as $r): ?>
                            <tr>
                            <th scope="row"><?= $r['id_reclamacao'] ?></th>
                            <td scope="row"><?= $r['categoria'] ?></td>
                            <td><?= $r['assunto'] ?></td>
                            <td><?= $r['status'] ?></td>
                            <td>
                                <button class="btn btn-success" type="button" onclick="acompanhar(this)" data-id="<?= $r['id_reclamacao'] ?>" data-categoria="<?= $r['categoria']?>" data-assunto="<?= $r['assunto'] ?>" data-sugestao="<?= $r['sugestao'] ?>" data-bairro="<?= $r['bairro'] ?>" data-rua="<?= $r['rua'] ?>" data-complemento="<?= $r['complemento'] ?>" data-foto="<?= $r['foto'] ?>" data-inicio="<?= $r['dataInicial'] ?>" data-fim="<?= $r['dataFinal'] ?>" data-status="<?= $r['status'] ?>">
                                    <i class="fas fa-search"></i>
                                </button>
                            </td>
                            </tr>
                            <?php endforeach;?>

                            <?php if (empty($reclamacoes)): ?>

                                <tr>
                                    <td colspan="6" class="text-center">
                                        Nenhuma solicitação encontrada.
                                    </td>
                                </tr>

                            <?php endif; ?> 
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- Rodapé -->
    <?php require_once("rodape.php") ?>
</body>




<div class="modal" tabindex="-1" id="modalAcompanhar">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Modal title</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>Modal body text goes here.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>



<script>
    function acompanhar(botao) {
        // Abre o modal
        const elemento = document.getElementById("modalAcompanhar");
        const modal = bootstrap.Modal.getOrCreateInstance(elemento);
        modal.show();
    }
</script>
</html>