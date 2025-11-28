<?php
include('conexao.php');

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}
$id = intval($_GET['id']);

// busca livro
$sql = "SELECT * FROM SuperBooks WHERE id = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) {
    echo "Livro não encontrado.";
    exit;
}
$livro = $res->fetch_assoc();

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo']);
    $descricao = trim($_POST['descricao']);
    $preco = str_replace(',', '.', $_POST['preco']);
    $desconto = intval($_POST['desconto']);
    $categoria = trim($_POST['categoria']);
    $imagem = $livro['imagem']; // manter atual por padrão

    if ($titulo === '' || $categoria === '' || $preco === '') {
        $erro = "Título, preço e categoria são obrigatórios.";
    } else {
        if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
            $nomeArquivo = uniqid('capa_') . '.' . $ext;
            $caminho = __DIR__ . "/uploads/" . $nomeArquivo;

            if (!is_dir(__DIR__ . '/uploads')) mkdir(__DIR__ . '/uploads', 0755, true);
            if (move_uploaded_file($_FILES['imagem']['tmp_name'], $caminho)) {
                // remover antiga se existir
                if (!empty($livro['imagem']) && file_exists(__DIR__ . "/uploads/" . $livro['imagem'])) {
                    unlink(__DIR__ . "/uploads/" . $livro['imagem']);
                }
                $imagem = $nomeArquivo;
            } else {
                $erro = "Falha ao enviar a nova imagem.";
            }
        }

        if ($erro === '') {
            $sql = "UPDATE SuperBooks SET titulo=?, descricao=?, preco=?, desconto=?, categoria=?, imagem=? WHERE id=?";
            $stmt = $conexao->prepare($sql);
            if (!$stmt) $erro = "Erro prepare: " . $conexao->error;
            else {
                $stmt->bind_param("ssdissi", $titulo, $descricao, $preco, $desconto, $categoria, $imagem, $id);
                if ($stmt->execute()) {
                    header("Location: dashboard.php");
                    exit;
                } else {
                    $erro = "Erro ao atualizar: " . $stmt->error;
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Editar Livro - SuperBooks</title>
<link rel="stylesheet" href="css/estilo.css">
</head>
<body>
<header>
  <h1>Editar Livro</h1>
  <a class="btn" href="dashboard.php">Voltar</a>
</header>

<main>
<?php if ($erro): ?>
  <p class="erro"><?= htmlspecialchars($erro) ?></p>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="formulario">
  <label>Título *</label>
  <input type="text" name="titulo" required value="<?= htmlspecialchars($livro['titulo']) ?>">

  <label>Descrição</label>
  <textarea name="descricao"><?= htmlspecialchars($livro['descricao']) ?></textarea>

  <label>Preço (R$) *</label>
  <input type="text" name="preco" required value="<?= htmlspecialchars($livro['preco']) ?>">

  <label>Desconto (%)</label>
  <input type="number" name="desconto" min="0" max="100" value="<?= htmlspecialchars($livro['desconto']) ?>">

  <label>Categoria *</label>
  <input type="text" name="categoria" required value="<?= htmlspecialchars($livro['categoria']) ?>">

  <label>Capa atual</label><br>
  <?php if ($livro['imagem']): ?>
    <img src="uploads/<?= htmlspecialchars($livro['imagem']) ?>" class="thumb"><br>
  <?php else: ?>
    <em>Sem capa</em><br>
  <?php endif; ?>

  <label>Substituir capa (opcional)</label>
  <input type="file" name="imagem" accept="image/*">

  <button type="submit">Salvar Alterações</button>
</form>
</main>
</body>
</html>
