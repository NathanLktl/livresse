<?php   
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header(header: 'Location: loginusuario.php');
    exit;
}

include '../bd.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim(string: $_POST['titulo']);
    $autor = trim(string: $_POST['autor']);
    $anoPubli = trim(string: $_POST['anoPubli']);
    $preco = trim(string: $_POST['preco']);
    $status = trim(string: $_POST['status']);
    $categoria_id = trim(string: $_POST['categoria']);
    $usuario_id = $_SESSION['usuario_id'];
    $imgCapa = null;

    if (isset($_FILES['imgCapa']) && $_FILES['imgCapa']['error'] === UPLOAD_ERR_OK) {
        $imgCapa = file_get_contents(filename: $_FILES['imgCapa']['tmp_name']);
    }
    if (empty($titulo) || empty($autor) || empty($anoPubli) || empty($preco) || empty($status) || empty($categoria_id)) {
        $message = 'Por favor, preencha todos os campos obrigatórios.';
    } elseif (!is_numeric(value: $anoPubli) || $anoPubli < 0 || $anoPubli > 2025) {
        $message = 'O ano de publicação deve ser um valor entre 0 e 2025.';
    } elseif (!is_numeric(value: $preco) || $preco < 0) {
        $message = 'O preço não pode ser negativo.';
    } else {
        try {
            $conn = new PDO(dsn: "mysql:host=$host;dbname=$dbname", username: $user, password: $password);
            $conn->setAttribute(attribute: PDO::ATTR_ERRMODE, value: PDO::ERRMODE_EXCEPTION);
            $sql = "INSERT INTO Livro (Titulo, Autor, AnoPubli, Preco, StatusLivro, ImgCapa, Usuario_IDUsuario, Categoria_idCategoria) 
                    VALUES (:titulo, :autor, :anoPubli, :preco, :status, :imgCapa, :usuario_id, :categoria_id)";
            
            $stmt = $conn->prepare(query: $sql);
            $stmt->bindParam(param: ':titulo', var: $titulo);
            $stmt->bindParam(param: ':autor', var: $autor);
            $stmt->bindParam(param: ':anoPubli', var: $anoPubli);
            $stmt->bindParam(param: ':preco', var: $preco);
            $stmt->bindParam(param: ':status', var: $status);
            $stmt->bindParam(param: ':usuario_id', var: $usuario_id);
            $stmt->bindParam(param: ':categoria_id', var: $categoria_id);

            if ($imgCapa) {
                $stmt->bindParam(param: ':imgCapa', var: $imgCapa, type: PDO::PARAM_LOB);
            } else {
                $stmt->bindValue(param: ':imgCapa', value: null, type: PDO::PARAM_NULL);
            }

            if ($stmt->execute()) {
                // Registra a ação no histórico
                $idLivro = $conn->lastInsertId();
                $acao = "Cadastro de Livro";
                $detalhes = "Livro cadastrado: Título - $titulo, Autor - $autor, Ano - $anoPubli, Preço - R$ $preco, Categoria ID - $categoria_id.";
                
                $sqlHistorico = "INSERT INTO Historico (IDLivro, Usuario_IDUsuario, Acao, Detalhes) 
                                    VALUES (:idLivro, :usuario_id, :acao, :detalhes)";
                $stmtHistorico = $conn->prepare(query: $sqlHistorico);
                $stmtHistorico->bindParam(param: ':idLivro', var: $idLivro, type: PDO::PARAM_INT); 
                $stmtHistorico->bindParam(param: ':usuario_id', var: $usuario_id, type: PDO::PARAM_INT);
                $stmtHistorico->bindParam(param: ':acao', var: $acao, type: PDO::PARAM_STR);
                $stmtHistorico->bindParam(param: ':detalhes', var: $detalhes, type: PDO::PARAM_STR);
                $stmtHistorico->execute();

                header('Location: ../usuario/perfilusuario.php?mensagem=Livro cadastrado com sucesso!');
                exit;
            } else {
                $message = 'Erro ao cadastrar o livro.';
            }
        } catch (PDOException $e) {
            $message = 'Erro: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Livro</title>
    <link rel="stylesheet" href="../styles/estilolivro/estilocadlivro.css">
</head>
<body>
    <div class="container">
        <h1>Cadastro de Livro</h1>
        <?php if (!empty($message)): ?>
            <p><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div>
                <label for="titulo">Título:</label>
                <input type="text" name="titulo" id="titulo" required>
            </div>
            <div>
                <label for="autor">Autor:</label>
                <input type="text" name="autor" id="autor" required>
            </div>
            <div>
                <label for="anoPubli">Ano de Publicação:</label>
                <input type="number" name="anoPubli" id="anoPubli" required min="0" max="2025">
            </div>
            <div>
                <label for="preco">Preço:</label>
                <input type="number" step="0.01" name="preco" id="preco" required min="0">
            </div>
            <div>
                <label for="status">Status:</label>
                <select name="status" id="status" required>
                    <option value="Disponivel">Disponível para a venda</option>
                    <option value="Indisponivel">Indisponível para a venda</option>
                </select>
            </div>
            <div>
                <label for="categoria">Categoria:</label>
                <select name="categoria" id="categoria" required>
                    <?php
                    try {
                        $conn = new PDO(dsn: "mysql:host=$host;dbname=$dbname", username: $user, password: $password);
                        $conn->setAttribute(attribute: PDO::ATTR_ERRMODE, value: PDO::ERRMODE_EXCEPTION);

                        $sql = "SELECT idCategoria, NomeCategoria FROM Categoria";
                        $stmt = $conn->query($sql);

                        while ($row = $stmt->fetch(mode: PDO::FETCH_ASSOC)) {
                            echo '<option value="' . htmlspecialchars(string: $row['idCategoria']) . '">' . htmlspecialchars(string: $row['NomeCategoria']) . '</option>';
                        }
                    } catch (PDOException $e) {
                        echo '<option value="">Erro ao carregar categorias</option>';
                    }
                    ?>
                </select>
            </div>
            <div>
                <label for="imgCapa">Imagem de Capa:</label>
                <input type="file" name="imgCapa" id="imgCapa" accept="image/*">
            </div>
            <div>
                <button type="submit">Cadastrar</button>
            </div>
        </form>
    </div>
</body>
</html>
