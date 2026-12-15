<?php 
$id_reclamacao = $_POST["Id_reclamacao"];
$categoria = $_POST["Categoria"];
$status = $_POST["Status"];

require_once("conexao.php");

$sql = "UPDATE tb_reclamacoesa SET 
categoria = :categoria, 
status = :status
WHERE id_reclamacao = :id_reclamacao";

$comando = $conn->prepare($sql);

$ok = $comando->execute([
    ':id_reclamacao' => $id_reclamacao,
    ':categoria'     => $categoria,
    ':status'        => $status
]);
session_start();
if ($ok) {
    $_SESSION["mensagem"] = "Atualização realizada com sucesso.";
    $_SESSION["tema"] = "success";
} else {
    $_SESSION["mensagem"] = "Não foi possível realizar o a atualização.";
    $_SESSION["tema"] = "danger";
}

header("Location: moderador.html.php");
?>

?>