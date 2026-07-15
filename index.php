<?php
require_once 'db.php';

// Handle Create
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $titulo = htmlspecialchars($_POST['titulo'] ?? '');
    $autor = htmlspecialchars($_POST['autor'] ?? '');
    $ano = htmlspecialchars($_POST['ano'] ?? '');

    $stmt = $pdo->prepare("INSERT INTO books (titulo, autor, ano) VALUES (?, ?, ?)");
    $stmt->execute([$titulo, $autor, $ano]);
    header('Location: index.php');
    exit;
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: index.php');
    exit;
}

// Fetch Items
$stmt = $pdo->query("SELECT * FROM books ORDER BY created_at DESC");
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle Edit
$editItem = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
    $stmt->execute([$editId]);
    $editItem = $stmt->fetch();
}

// Handle Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $id = (int)$_POST['id'];
    $titulo = htmlspecialchars($_POST['titulo'] ?? '');
    $autor = htmlspecialchars($_POST['autor'] ?? '');
    $ano = htmlspecialchars($_POST['ano'] ?? '');

    $stmt = $pdo->prepare("UPDATE books SET titulo = ?, autor = ?, ano = ? WHERE id = ?");
    $stmt->execute([$titulo, $autor, $ano, $id]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>
<body>
    <div class="background">
        <div class="blob1"></div>
        <div class="blob2"></div>
    </div>

    <div class="container">
        <header>
            <h1><i class="ph-fill ph-books"></i> Biblioteca</h1>
            <p>Gerencie seus livros</p>
        </header>

        <section class="form-section glass">
            <?php if ($editItem): ?>
                <h2>Editar Registro</h2>
                <form action="index.php" method="POST">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?= $editItem['id'] ?>">
                    <div class="input-group">
                        <label for="titulo">Título do Livro</label>
                        <input type="text" id="titulo" name="titulo" value="<?= htmlspecialchars($editItem['titulo']) ?>"  required>
                    </div>
                    <div class="input-group">
                        <label for="autor">Autor</label>
                        <input type="text" id="autor" name="autor" value="<?= htmlspecialchars($editItem['autor']) ?>"  required>
                    </div>
                    <div class="input-group">
                        <label for="ano">Ano</label>
                        <input type="number" id="ano" name="ano" value="<?= htmlspecialchars($editItem['ano']) ?>"  >
                    </div>
                    <div class="form-actions">
                        <a href="index.php" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                    </div>
                </form>
            <?php else: ?>
                <h2>Novo Registro</h2>
                <form action="index.php" method="POST">
                    <input type="hidden" name="action" value="create">
                    <div class="input-group">
                        <label for="titulo">Título do Livro</label>
                        <input type="text" id="titulo" name="titulo" placeholder="O Senhor dos Anéis"  required>
                    </div>
                    <div class="input-group">
                        <label for="autor">Autor</label>
                        <input type="text" id="autor" name="autor" placeholder="J.R.R. Tolkien"  required>
                    </div>
                    <div class="input-group">
                        <label for="ano">Ano</label>
                        <input type="number" id="ano" name="ano" placeholder="1954"  >
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="ph ph-plus"></i> Adicionar</button>
                </form>
            <?php endif; ?>
        </section>

        <section class="items-section">
            <?php if (empty($items)): ?>
                <div class="empty-state glass">
                    <i class="ph ph-books"></i>
                    <p>Nenhum registro encontrado.</p>
                </div>
            <?php else: ?>
                <div class="item-list">
                    <?php foreach ($items as $item): ?>
                        <div class="item-card glass">
                            <div class="item-content">
                                <h3><?= htmlspecialchars($item['titulo']) ?></h3>
                                <p class="item-details">
                                    <span><strong>Autor:</strong> <?= htmlspecialchars($item['autor']) ?></span><br>
                                    <span><strong>Ano:</strong> <?= htmlspecialchars($item['ano']) ?></span><br>
                                </p>
                            </div>
                            <div class="item-actions">
                                <a href="index.php?edit=<?= $item['id'] ?>" class="btn-icon" title="Editar">
                                    <i class="ph ph-pencil-simple"></i>
                                </a>
                                <a href="index.php?delete=<?= $item['id'] ?>" class="btn-icon delete" title="Excluir" onclick="return confirm('Tem certeza que deseja excluir?');">
                                    <i class="ph ph-trash"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</body>
</html>