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
if($senha == $confirmarSenha){
    $senhaHash = password_hash($Senha, PASSWORD_DEFAULT);

    //Conexão com Banco de Dados
    require_once("conexao.php");

    $sql = "INSERT INTO tb_usuarios (nome, cpf, email, senha, notificacao) VALUES (:nome, :cpf, :email, :senha, :notificacao);";
    
    $comando = $conn->prepare($sql);
    
    $comando->execute([
        ':nome' => $nome,
        ':cpf' => $cpf, 
        ':email' => $email, 
        ':senha' => $senhaHash, 
        ':notificacao' => $notificacao
    ]);
}
?>