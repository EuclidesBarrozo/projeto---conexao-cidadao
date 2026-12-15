<?php 
$nome = $_POST["Nome"];
$cpf = $_POST["CPF"];
$email = $_POST["Email"];
$Senha = $_POST["Senha"];
$confirmarSenha = $_POST["ConfirmarSenha"];
if(isset($_POST["Notificacao"])){
    $notificacao = TRUE;
}
else{
    $notificacao = FALSE;
}
if($Senha == $confirmarSenha){
    $senhaHash = password_hash($Senha, PASSWORD_DEFAULT);

    //Conexão com Banco de Dados
    require_once("conexao.php");

    $sql = "INSERT INTO tb_usuarios (nome, cpf, email, senha, notificacao) VALUES (:nome, :cpf, :email, :senha, :notificacao);";
    
    $comando = $conn->prepare($sql);
    
    $ok = $comando->execute([
        ':nome' => $nome,
        ':cpf' => $cpf, 
        ':email' => $email, 
        ':senha' => $senhaHash, 
        ':notificacao' => $notificacao
    ]);
    session_start();
    if ($ok) {
        $_SESSION["mensagem"] = "Cadastro realizada com sucesso.";
        $_SESSION["tema"] = "success";
    } else {
        $_SESSION["mensagem"] = "Não foi possível realizar o cadastro.";
        $_SESSION["tema"] = "danger";
    }
    header("Location: login.html.php");
}
?>