<?php
$nome = "Ana";
$email = "ana@gmail.com";
$Senha = "123";
$categoria = "Moderador";

$senhaHash = password_hash($Senha, PASSWORD_DEFAULT);

//Conexão com Banco de Dados
require_once("conexao.php");

$sql = "INSERT INTO tb_servidores (nome, email, senha, categoria, status) VALUES (:nome, :email, :senha, :categoria, :status);";
$comando = $conn->prepare($sql);
$comando->execute([
    ':nome' => $nome,
    ':email' => $email,
    ':senha' => $senhaHash,
    ':categoria' => $categoria,
    ':status' => "Ativo"
]);
?>