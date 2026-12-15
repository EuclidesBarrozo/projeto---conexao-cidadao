<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Recupera mensagem de erro
$mensagem = $_SESSION["mensagem"] ?? "";
$tema = $_SESSION["tema"] ?? "";

unset($_SESSION["mensagem"]);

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
   
    <?php if (!empty($mensagem)): ?>
        <div class="alert alert-<?= $tema ?> alert-dismissible fade show">
            <?= htmlspecialchars($mensagem) ?>
    
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div> 
    <?php endif; ?>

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
                                <button class="btn btn-success" type="button" onclick="acompanhar(this)" 
                                data-id="<?= $r['id_reclamacao'] ?>" 
                                data-protocolo="<?= $r['protocolo'] ?>" 
                                data-categoria="<?= $r['categoria']?>" data-assunto="<?= $r['assunto'] ?>" 
                                data-descricao="<?= $r['descricao'] ?>"
                                data-sugestao="<?= $r['sugestao'] ?>" data-bairro="<?= $r['bairro'] ?>" data-rua="<?= $r['rua'] ?>" data-complemento="<?= $r['complemento'] ?>" data-foto="<?= $r['foto'] ?>" data-inicio="<?= $r['dataInicial'] ?>" data-fim="<?= $r['dataFinal'] ?>" data-status="<?= $r['status'] ?>">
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



<!--Modal de Reclamações-->
<div class="modal" tabindex="-1" id="modalAcompanhar">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Acompanhamento de Reclamações</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
            <form action="moderador.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="Id_reclamacao" id="Id_reclamacao"> 
                <div class="mb-3">
                    <label for="Protocolo" class="form-label">Protocolo</label>
                    <input type="text" class="form-control" id="Protocolo" aria-describedby="Protocolo" name="Protocolo" readonly>
                </div>

                <div class="mb-3">
                    <label for="Data" class="form-label">Data Inicial</label>
                    <input type="date" class="form-control" id="Data" aria-describedby="Data" name="Data" readonly>
                </div>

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
                    <input type="text" class="form-control" id="Assunto" aria-describedby="Assunto" name="Assunto" readonly>
                </div>
                
                <div class="mb-3">
                    <label for="Descrição" class="form-label">Descrição</label>
                    <textarea class="form-control" id="Descrição" rows="3" name="Descricao" readonly></textarea>
                </div>

                <div class="mb-3">
                    <label for="Sugestão" class="form-label">Sugestão</label>
                    <textarea class="form-control" id="Sugestão" rows="3" name="Sugestao" readonly></textarea>
                </div>
                
                <div class="mb-3">
                    <label for="Bairro" class="form-label">Bairro</label>
                    <input type="text" class="form-control" id="Bairro" aria-describedby="Bairro" name="Bairro" readonly>
                </div>

                <div class="mb-3">
                    <label for="Rua" class="form-label">Rua</label>
                    <input type="text" class="form-control" id="Rua" aria-describedby="Rua" name="Rua" readonly>
                </div>

                <div class="mb-3">
                    <label for="Complemento" class="form-label">Complemento</label>
                    <textarea class="form-control" id="Complemento" rows="3" name="Complemento" readonly></textarea>
                </div>

                <div class="mb-3">
                    <label for="Foto" class="form-label">Foto</label>
                    <div id="fotoContainer"></div>
                </div>

                

                <div class="mb-3">
                    <label for="Resposta" class="form-label">Mensagem de Resposta</label>
                    <textarea class="form-control" id="Resposta" rows="3" name="Resposta"></textarea>
                </div>
                                
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="Status" id="Encaminhada" value="Encaminhada" checked>
                    <label class="form-check-label" for="Encaminhada">
                        Encaminhada para o setor responsável
                    </label>
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="radio" name="Status" id="Cancelada" value="Cancelada">
                    <label class="form-check-label" for="Cancelada">
                        Cancelada
                    </label>
                </div>
                

                
                <button type="submit" class="btn btn-primary">Salvar</button>
            </form>

      </div>
    
    </div>
  </div>
</div>



<script>
    function acompanhar(botao) {
        // Captura os dados do botão clicado
        const dados = botao.dataset;
        // Preenche os campos do modal
        document.getElementById("Id_reclamacao").value = dados.id;
        document.getElementById("Protocolo").value     = dados.protocolo;
        document.getElementById("Categoria").value     = dados.categoria;
        document.getElementById("Assunto").value       = dados.assunto;
        document.getElementById("Descrição").value     = dados.descricao;
        document.getElementById("Sugestão").value      = dados.sugestao;
        document.getElementById("Bairro").value        = dados.bairro;
        document.getElementById("Rua").value           = dados.rua;
        document.getElementById("Complemento").value   = dados.complemento;
        document.getElementById("Data").value        = dados.inicio.substring(0,10);

        // Exibe a foto, caso exista
        const fotoContainer = document.getElementById("fotoContainer");
        if (dados.foto) {
            fotoContainer.innerHTML = `
                <img src="./${dados.foto}" class="img-fluid rounded"
                    style="max-height: 250px;"> `;
        } else {
            fotoContainer.innerHTML = "Nenhuma foto disponível.";
        }

        // Abre o modal
        //PROCURA UM ELEMENTO DENTRO DO DOCUMETO QUE TENHA O ID=modalAcompanhar
        //GUARDA ESSE ELEMENTO NA VARIÁVEL
        const elemento = document.getElementById("modalAcompanhar");
        const modal = bootstrap.Modal.getOrCreateInstance(elemento);
        modal.show();
    }
</script>
</html>