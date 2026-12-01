<?php
require "../sessao.php";
require "../config/conexao.php";

$id = $_GET["id"];

$stmt = $conn->prepare("DELETE FROM fornecedor WHERE id_fornecedor = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: ../fornecedores.php");
exit;
?>
