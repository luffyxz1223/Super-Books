<?php
include('conexao.php');
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>SuperBooks - Dashboard</title>
<link rel="stylesheet" href="css/estilo.css">
</head>
<body>
<header>
  <h1>SuperBooks - Livros</h1>
  <a class="btn" href="create.php">Novo Livro</a>
</header>

<main>
<?php
$res = $conexao->query("SELECT * FROM SuperBooks ORDER BY created_at DESC");
if (!$res) {
    echo "<p class='erro'>Erro ao buscar livros: " . $conexao->error . "</p>";
    exit;
}
?>
<table class="tabela">
  <thead>
    <tr>
      <th>ID</th>
      <th>Capa</th>
      <th>Título</th>
      <th>Categoria</th>
      <th>Preço</th>
      <th>Desconto</th>
      <th>Ações</th>
    </tr>
  </thead>
  <tbody>
<?php while ($l = $res->fetch_assoc()): ?>
    <tr>
      <td><?= $l['id'] ?></td>
      <td>
        <?php if ($l['imagem']): ?>
          <img src="uploads/<?= htmlspecialchars($l['imagem']) ?>" class="thumb">
        <?php else: ?>
          <span class="sem-imagem">Sem capa</span>
        <?php endif; ?>
      </td>
      <td><?= htmlspecialchars($l['titulo']) ?></td>
      <td><?= htmlspecialchars($l['categoria']) ?></td>
      <td>R$ <?= number_format($l['preco'], 2, ',', '.') ?></td>
      <td><?= intval($l['desconto']) ?>%</td>
      <td>
        <a class="acao editar" href="editar.php?id=<?= $l['id'] ?>">Editar</a>
        <a class="acao excluir" href="excluir.php?id=<?= $l['id'] ?>" onclick="return confirm('Deseja excluir este livro?');">Excluir</a>
      </td>
    </tr>
<?php endwhile; ?>
  </tbody>
</table>
</main>
</body>
</html>
