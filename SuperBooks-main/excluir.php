<?php
include('conexao.php');

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}
$id = intval($_GET['id']);

// pega imagem
$sql = "SELECT imagem FROM SuperBooks WHERE id = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows) {
    $row = $res->fetch_assoc();
    if (!empty($row['imagem']) && file_exists(__DIR__ . "/uploads/" . $row['imagem'])) {
        unlink(__DIR__ . "/uploads/" . $row['imagem']);
    }
}

// exclui registro
$sql = "DELETE FROM SuperBooks WHERE id = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: dashboard.php");
exit;
?>
