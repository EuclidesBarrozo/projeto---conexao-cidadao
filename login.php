<?php 
$email = $_POST["Email"];
$Senha = $_POST["Senha"];
$tipo = $_POST["TipoUsuario"];

//VERIFICA O TIPO DE USUÁRIO
if($tipo == "Cidadao"){
    //PROCURA O USUÁRIO NA TABELA tb_usuarios
    //Conexão
    require_once("conexao.php");

    //COMANDO SQL DE PESQUISA (EMAIL E SENHA)
    $sql = "SELECT id_usuario, nome, email, senha FROM tb_usuarios WHERE email = :email";
    
    $comando = $conn->prepare($sql);
    $comando->execute([
        ':email' => $email
    ]);
    //REALIZA A PESQUISA E RETORNA UM ARRAY(VETOR) ASSOCIATIVO
    $usuario = $comando->fetch(PDO::FETCH_ASSOC);
    
    if($usuario && password_verify($Senha, $usuario['senha'])){
        //GUARADAR INFORMAÇÕES EM SESSÕES
        session_start();
        $_SESSION['perfil'] = "Cidadao";
        $_SESSION['id_usuario'] = $usuario['id_usuario'];
        $_SESSION['nome'] = $usuario['nome'];
        header("Location:index.php");
    }
}
if ($tipo == "Servidor") {
    //PROCURA O USUÁRIO NA TABELA tb_usuarios
    //Conexão
    require_once("conexao.php");

    //COMANDO SQL DE PESQUISA (EMAIL E SENHA)
    $sql = "SELECT * FROM tb_servidores WHERE email = :email";

    $comando = $conn->prepare($sql);
    $comando->execute([
        ':email' => $email
    ]);
    //REALIZA A PESQUISA E RETORNA UM ARRAY(VETOR) ASSOCIATIVO
    $servidor = $comando->fetch(PDO::FETCH_ASSOC);

    if ($servidor && password_verify($Senha, $servidor['senha'])) {
        //GUARADAR INFORMAÇÕES EM SESSÕES

        session_start();
        $_SESSION['perfil'] = "Servidor";
        $_SESSION['id_usuario'] = $servidor['id_usuario'];
        $_SESSION['nome'] = $servidor['nome'];
        $_SESSION['categoria'] = $servidor['categoria'];

        if($servidor['categoria'] == "Moderador"){
            header("Location:moderador.html.php");
        }
    }
}
?>