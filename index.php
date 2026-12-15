<!DOCTYPE html>
<html lang="pt-br">
<head>
    <!-- links das bibliotecas e frameworks-->
   <?php require_once("head.php") ?>
</head>
<body class="d-flex flex-column min-vh-100">
  
   <!--menu de navegação do site-->
    <?php require_once("cabecalho.php") ?>

<div class="container mt-3">
  
  <div class="card">
    <div class="card-body">
      <h5 class="card-title">Sua voz faz a diferença!</h5>  
      <p class="card-text">Esse é um espaço para compartilhar reclamações e sugestões para melhorar a cidade.</p>
    </div>
  </div>

  <div class="row d-flex justify-content-around mt-3">

    <a class="col-md-4 col-sm-12 text-decoration-none" style="color: #bf0508d2"     href="reclamacoes.html.php">
      <div class="card mb-2" style="background-color: #ab040728">
        <div class="card-body">
          <h5 class="card-title">Reclamações</h5>  
          <p class="card-text">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Corrupti accusantium ipsam amet.</p>
        </div>
      </div>
    </a>

    <a class="col-md-4 col-sm-12 text-decoration-none" style="color: #068f03d2"     href="#">
      <div class="card mb-2 " style="background-color: #03980628">
        <div class="card-body">
          <h5 class="card-title">Sugestões</h5>  
          <p class="card-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Provident nulla asperiores obcaecati magni at ea quod eaque rem odit voluptas.</p>
        </div>
      </div>
    </a>

    <a class="col-md-4 col-sm-12 text-decoration-none" style="color: #acae02ea"     href="#">
      <div class="card mb-2" style="background-color: #e1e50320">
        <div class="card-body">
          <h5 class="card-title">Acompanhar Solicitações</h5>  
          <p class="card-text">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Doloribus facilis numquam saepe sint tenetur.</p>
        </div>
      </div>
    </a>
  </div>

</div>

 
<!-- Rodapé -->
<?php require_once("rodape.php") ?>

 <!-- JavaScript Bundle with Popper -->
    <!-- JavaScript Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-u1OknCvxWvY5kfmNBILK2hRnQC3Pr17a+RTT6rIHI7NnikvbZlHgTPOOmMi466C8"
        crossorigin="anonymous"></script>
</body>
</html>