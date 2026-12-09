<?php
//VERIFICA SE NENHUMA SESSÃO ESTÁ INICIADA
if (session_status() === PHP_SESSION_NONE) {
    //INICIA A SESSÃO
    session_start();
}

//session_destroy();
?>

<nav class="navbar navbar-expand-lg bg-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">
            <img src="./img/logo.png" height="42">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="index.php">Início</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="reclamacoes.html.php">Reclamações</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Sugestões</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link">Acompanhar Solicitações</a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto px-3">
                <li class="nav-item mx-1">
                    <a class="nav-link">A+</a>
                </li>
                <li class="nav-item mx-1">
                    <a class="nav-link">A-</a>
                </li>

                <li class="nav-item mx-1">
                    <a class="navbar-brand" href="#">
                        <img src="./img/contraste.png" height="32">
                    </a>
                </li>
                <?php if(isset($_SESSION['id_usuario']) && $_SESSION['perfil'] == 'Cidadao') { ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fa-solid fa-circle-user"></i>
                        <?php echo $_SESSION['nome'];?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="#">Perfil</a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#">Sair</a>
                        </li>
                    </ul>
                </li>
                <?php } else { ?>
                <li class="nav-item mx-1">
                    <a class="nav-link" href="login.html.php">Entrar</a>
                </li>
                <?php } ?>
            </ul>

        </div>
    </div>
</nav>

