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
    $usuarioId = $_SESSION['usuario_id'];
    $Termopesquisa = isset($_GET['pesquisar']) ? trim(string: $_GET['pesquisar']) : '';

    $Primtermo = $Termopesquisa;

    $sql = "SELECT IDLivro, Titulo, Autor, AnoPubli, Preco, StatusLivro, ImgCapa, Categoria_IDCategoria 
            FROM Livro 
            WHERE Usuario_IDUsuario = :usuario_id";

    if (!empty($Termopesquisa)) {
        $sql .= " AND (
            Titulo LIKE :Termopesquisa OR 
            Autor LIKE :Termopesquisa OR 
            StatusLivro LIKE :Termopesquisa
        )";
    }

    $stmt = $conn->prepare(query: $sql);
    $stmt->bindParam(param: ':usuario_id', var: $usuarioId);
    if (!empty($Termopesquisa)) {
        $Termopesquisa = '%' . $Termopesquisa . '%';
        $stmt->bindParam(param: ':Termopesquisa', var: $Termopesquisa);
    }

    $stmt->execute();

    $livros = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (isset($_GET['excluir']) && is_numeric($_GET['excluir'])) {
        $idLivro = $_GET['excluir'];
        $sqlDelete = "DELETE FROM Livro WHERE IDLivro = :idLivro AND Usuario_IDUsuario = :usuario_id";
        $stmtDelete = $conn->prepare(query: $sqlDelete);
        $stmtDelete->bindParam(param: ':idLivro', var: $idLivro);
        $stmtDelete->bindParam(param: ':usuario_id', var: $usuarioId);
        if ($stmtDelete->execute()) {
            header(header: 'Location: meuslivros.php?mensagem=Livro excluído com sucesso!');
            exit;
        }
    }
} catch (PDOException $e) {
    $erro = "Erro ao buscar os livros: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../styles/estilolivro/estilomlivro.css">
    <style>
        
    </style>
    <title>Meus Livros</title>
</head>
<body>
    <div class="container">
        <h1>Meus Livros</h1>

<div class="pesquisa-container">
    <form method="GET" action="meuslivros.php" class="pesquisa-form">
        <input 
            type="text" 
            name="pesquisar" 
            placeholder="Pesquise" 
            value="<?php echo htmlspecialchars(string: $Primtermo, flags: ENT_QUOTES, encoding: 'UTF-8'); ?>"
        >
        <button type="submit" class="btn">Pesquisar</button>
    </form>
</div>


        <?php if (isset($erro)): ?>
            <p class="erro">
                <?php echo htmlspecialchars(string: $erro, flags: ENT_QUOTES, encoding: 'UTF-8'); ?></p>
        <?php elseif (empty($livros)): ?>

            <p>Você ainda não cadastrou nenhum livro.</p>
        <?php else: ?>

            <?php foreach ($livros as $livro): ?>
                <div class="livro">

                    <?php if ($livro['ImgCapa']): ?>
                        <img src="data:image/jpeg;base64,<?php echo base64_encode(string: $livro['ImgCapa']); ?>" alt="Capa do Livro">
                    <?php else: ?>

                        <img src="../imagens/placeholder-capa.jpg" alt="Sem capa disponível">
                    <?php endif; ?>

                    <div class="livro-info">
                        <h2><?php echo htmlspecialchars($livro['Titulo'], flags: ENT_QUOTES, encoding: 'UTF-8'); ?></h2>

                        <p><strong>Autor:</strong> <?php echo htmlspecialchars(string: $livro['Autor'], flags: ENT_QUOTES, encoding: 'UTF-8'); ?></p>
                        
                        <p><strong>Ano de Publicação:</strong> <?php echo htmlspecialchars(string: $livro['AnoPubli'], flags: ENT_QUOTES, encoding: 'UTF-8'); ?></p>
                        
                        <p><strong>Preço:</strong> R$ <?php echo number_format(num: $livro['Preco'], decimals: 2, decimal_separator: ',', thousands_separator: '.'); ?></p>
                        
                        <p><strong>Status:</strong> <?php echo htmlspecialchars(string: $livro['StatusLivro'], flags: ENT_QUOTES, encoding: 'UTF-8'); ?></p>
                        
                        <p><strong>Categoria:</strong> 
                            <?php 
                            switch ($livro['Categoria_IDCategoria']) {
                                case 1: echo "Ficção"; break;
                                case 2: echo "Não-Ficção"; break;
                                case 3: echo "Material Acadêmico"; break;
                            }
                            ?> 
                        </p>
                        <div class="actions">
                            <a href="atualizalivro.php?id=<?php echo htmlspecialchars(string: $livro['IDLivro'], flags: ENT_QUOTES, encoding: 'UTF-8'); ?>" class="editar">Editar</a>
                            <a href="meuslivros.php?excluir=<?php echo htmlspecialchars(string: $livro['IDLivro'], flags: ENT_QUOTES, encoding: 'UTF-8'); ?>" class="excluir" onclick="return confirm('Tem certeza que deseja excluir este livro?')">Excluir</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <div class="btn-container">
            <a href="cadastralivro.php" class="btn">Cadastrar Livro</a>
            <a href="../usuario/perfilusuario.php" class="btn">Voltar ao Perfil</a>
        </div>
    </div>
</body>
</html>
