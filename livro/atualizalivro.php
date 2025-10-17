<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header(header: 'Location: loginusuario.php');
    exit;
}

include '../bd.php';

try {
    $conn = new PDO(dsn: "mysql:host=$host;dbname=$dbname", username: $user, password: $password);
    $conn->setAttribute(attribute: PDO::ATTR_ERRMODE, value: PDO::ERRMODE_EXCEPTION);
    if (!isset($_GET['id']) || !is_numeric(value: $_GET['id'])) {
        header(header: 'Location: meuslivros.php?erro=Livro inválido.');
        exit;
    }

    $idLivro = $_GET['id'];
    $usuarioId = $_SESSION['usuario_id'];

    $sql = "SELECT Titulo, Autor, AnoPubli, Preco, StatusLivro, Categoria_IDCategoria 
            FROM Livro 
            WHERE IDLivro = :idLivro AND Usuario_IDUsuario = :usuario_id";
    $stmt = $conn->prepare(query: $sql);
    $stmt->bindParam(param: ':idLivro', var: $idLivro, type: PDO::PARAM_INT);
    $stmt->bindParam(param: ':usuario_id', var: $usuarioId, type: PDO::PARAM_INT);
    $stmt->execute();

    $livro = $stmt->fetch(mode: PDO::FETCH_ASSOC);
    if (!$livro) {
        header(header: 'Location: meuslivros.php?erro=Livro não encontrado.');
        exit;
    }

    // Processa a atualização
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $titulo = $_POST['titulo'] ?? '';
        $autor = $_POST['autor'] ?? '';
        $anoPubli = $_POST['anoPubli'] ?? '';
        $preco = $_POST['preco'] ?? '';
        $status = $_POST['status'] ?? '';
        $categoria = $_POST['categoria'] ?? '';

        if ($titulo && $autor && $anoPubli && $preco && $status && $categoria) {
            $sqlUpdate = "UPDATE Livro 
                            SET Titulo = :titulo, Autor = :autor, AnoPubli = :anoPubli, Preco = :preco, 
                            StatusLivro = :statuslivro, Categoria_IDCategoria = :categoria 
                            WHERE IDLivro = :idLivro AND Usuario_IDUsuario = :usuario_id";
            $stmtUpdate = $conn->prepare(query: $sqlUpdate);
            $stmtUpdate->bindParam(param: ':titulo', var: $titulo);
            $stmtUpdate->bindParam(param: ':autor', var: $autor);
            $stmtUpdate->bindParam(param: ':anoPubli', var: $anoPubli);
            $stmtUpdate->bindParam(param: ':preco', var: $preco);
            $stmtUpdate->bindParam(param: ':statuslivro', var: $status);
            $stmtUpdate->bindParam(param: ':categoria', var: $categoria, type: PDO::PARAM_INT);
            $stmtUpdate->bindParam(param: ':idLivro', var: $idLivro, type: PDO::PARAM_INT);
            $stmtUpdate->bindParam(param: ':usuario_id', var: $usuarioId, type: PDO::PARAM_INT);

            if ($stmtUpdate->execute()) {
                header('Location: meuslivros.php?mensagem=Livro atualizado com sucesso!');
                exit;
            } else {
                $erro = "Erro ao atualizar o livro. Tente novamente.";
            }
        } else {
            $erro = "Preencha todos os campos.";
        }
    }
} catch (PDOException $e) {
    $erro = "Erro ao buscar ou atualizar o livro: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../styles/estilolivro/estiloatlivro.css">
    <title>Editar Livro</title>
</head>
<body>
    <div class="container">
        <h1>Editar Livro</h1>

        <?php if (isset($erro)): ?>
            <p class="erro"><?php echo htmlspecialchars($erro); ?></p>
        <?php endif; ?>
        <?php if (isset($livro)): ?>
            <form action="" method="post">
                <label for="titulo">Título:</label>
                <input type="text" id="titulo" name="titulo" value="<?php echo htmlspecialchars($livro['Titulo']); ?>" required>

                <label for="autor">Autor:</label>
                <input type="text" id="autor" name="autor" value="<?php echo htmlspecialchars($livro['Autor']); ?>" required>

                <label for="anoPubli">Ano de Publicação:</label>
                <input type="number" id="anoPubli" name="anoPubli" value="<?php echo htmlspecialchars($livro['AnoPubli']); ?>" required>

                <label for="preco">Preço (R$):</label>
                <input type="number" step="0.01" id="preco" name="preco" value="<?php echo htmlspecialchars($livro['Preco']); ?>" required>

                <label for="status">Status:</label>
                <select id="status" name="status" required>
                    <option value="Disponível" <?php echo $livro['StatusLivro'] == 'Disponível' ? 'selected' : ''; ?>>Disponível</option>
                    <option value="Indisponível" <?php echo $livro['StatusLivro'] == 'Indisponível' ? 'selected' : ''; ?>>Indisponível</option>
                </select>
                
                <label for="categoria">Categoria:</label>
                <select id="categoria" name="categoria" required>
                    <option value="1" <?php echo $livro['Categoria_IDCategoria'] == 1 ? 'selected' : ''; ?>>Ficção</option>
                    <option value="2" <?php echo $livro['Categoria_IDCategoria'] == 2 ? 'selected' : ''; ?>>Não-Ficção</option>
                    <option value="3" <?php echo $livro['Categoria_IDCategoria'] == 3 ? 'selected' : ''; ?>>Material Acadêmico</option>
                </select>

                <button type="submit">Atualizar Livro</button>
                <a href="meuslivros.php" class="btn">Cancelar Alterações</a>
            </form>
        <?php else: ?>
            <p class="erro">Livro não encontrado.</p>
        <?php endif; ?>
    </div>
</body>
</html>
