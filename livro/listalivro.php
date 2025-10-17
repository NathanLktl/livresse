<?php
session_start();
include '../bd.php';

try {
    $conn = new PDO(dsn: "mysql:host=$host;dbname=$dbname", username: $user, password: $password);
    $conn->setAttribute(attribute: PDO::ATTR_ERRMODE, value: PDO::ERRMODE_EXCEPTION);

    $usuarioLogadoId = isset($_SESSION['usuario_id']) ? $_SESSION['usuario_id'] : 0;
    $sqlUsuario = "SELECT Nome, Email FROM Usuario WHERE IDUsuario = :idUsuario";
    $stmtUsuario = $conn->prepare(query: $sqlUsuario);
    $stmtUsuario->bindParam(param: ':idUsuario', var: $usuarioLogadoId, type: PDO::PARAM_INT);
    $stmtUsuario->execute();

    $usuarioLogado = $stmtUsuario->fetch(mode: PDO::FETCH_ASSOC);
    $nomeInteressado = $usuarioLogado['Nome'];
    $emailInteressado = $usuarioLogado['Email'];

    $sql = "SELECT l.IDLivro, l.Titulo, l.Autor, l.AnoPubli, l.Preco, l.StatusLivro, l.ImgCapa, c.NomeCategoria AS Categoria, u.Nome AS Usuario, u.IDUsuario AS UsuarioDonoID 
            FROM Livro l
            INNER JOIN Categoria c ON l.Categoria_IDCategoria = c.IDCategoria
            INNER JOIN Usuario u ON l.Usuario_IDUsuario = u.IDUsuario
            WHERE l.Usuario_IDUsuario != :usuarioLogadoId AND l.StatusLivro = 'Disponível'";
    $stmt = $conn->prepare(query: $sql);
    $stmt->bindParam(param: ':usuarioLogadoId', var: $usuarioLogadoId, type: PDO::PARAM_INT);
    $stmt->execute();
    $livros = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (isset($_POST['interesse'])) {
        $livroId = filter_input(type: INPUT_POST, var_name: 'livro_id', filter: FILTER_SANITIZE_NUMBER_INT);
        $usuarioDonoId = filter_input(type: INPUT_POST, var_name: 'usuario_dono_id', filter: FILTER_SANITIZE_NUMBER_INT);

        if ($livroId && $usuarioDonoId) {
            $sqlNotificacao = "INSERT INTO Notificacao (Mensagem, Livro_IDLivro, IDUsuarioInteressado, IDDonoLivro, NomeInteressado, EmailInteressado) 
                                VALUES (:mensagem, :livro_id, :interessado_id, :dono_id, :nomeInteressado, :emailInteressado)";
            $stmtNotificacao = $conn->prepare(query: $sqlNotificacao);
            $stmtNotificacao->bindValue(param: ':mensagem', value: 'Um usuário demonstrou interesse no seu livro.', type: PDO::PARAM_STR);
            $stmtNotificacao->bindParam(param: ':livro_id', var: $livroId, type: PDO::PARAM_INT);
            $stmtNotificacao->bindParam(param: ':interessado_id', var: $usuarioLogadoId, type: PDO::PARAM_INT);
            $stmtNotificacao->bindParam(param: ':dono_id', var: $usuarioDonoId, type: PDO::PARAM_INT);
            $stmtNotificacao->bindParam(param: ':nomeInteressado', var: $nomeInteressado, type: PDO::PARAM_STR);
            $stmtNotificacao->bindParam(param: ':emailInteressado', var: $emailInteressado, type: PDO::PARAM_STR);

            if ($stmtNotificacao->execute()) {
                $mensagem = "O dono do livro foi notificado do seu interesse.";
            } else {
                $mensagem = "Erro ao registrar o interesse. Tente novamente.";
            }
        } else {
            $mensagem = "Informações inválidas enviadas. Tente novamente.";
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
    <link rel="stylesheet" href="../styles/estilolivro/estilolilivro.css">
    <title>Livros Cadastrados</title>
</head>
<body>
    <div class="container">
        <h1>Livros Disponíveis</h1>
        <?php if (isset($erro)): ?>
            <p class="erro"><?php echo htmlspecialchars(string: $erro); ?></p>
        <?php elseif (empty($livros)): ?>
            <p>Nenhum livro foi encontrado.</p>
        <?php else: ?>
            <div class="livros-wrapper">
                <?php foreach ($livros as $livro): ?>
                    <div class="livro">
                        <?php if ($livro['ImgCapa']): ?>
                            <img src="data:image/jpeg;base64,<?php echo base64_encode(string: $livro['ImgCapa']); ?>" alt="Capa do Livro">
                        <?php else: ?>
                            <img src="../imagens/placeholder-capa.jpg" alt="Sem capa disponível">
                        <?php endif; ?>

                        <div class="livro-info">
                            <h2><?php echo htmlspecialchars(string: $livro['Titulo']); ?></h2>
                            <p><strong>Autor:</strong> <?php echo htmlspecialchars(string: $livro['Autor']); ?></p>
                            <p><strong>Ano de Publicação:</strong> <?php echo htmlspecialchars(string: $livro['AnoPubli']); ?></p>
                            <p><strong>Preço:</strong> R$ <?php echo number_format(num: $livro['Preco'], decimals: 2, decimal_separator: ',', thousands_separator: '.'); ?></p>
                            <p><strong>Cadastrado por:</strong> <?php echo htmlspecialchars(string: $livro['Usuario']); ?></p>
                        </div>

                        <form method="POST">
                            <input type="hidden" name="livro_id" value="<?php echo $livro['IDLivro']; ?>">
                            <input type="hidden" name="usuario_dono_id" value="<?php echo $livro['UsuarioDonoID']; ?>">
                            <button type="submit" name="interesse" class="btn-interesse">Tenho Interesse</button>
                        </form>
                    </div>

                    <div class="btn-opt">
                        <a href="cadastralivro.php" class="btn">Cadastrar Livro</a>
                        <a href="../usuario/perfilusuario.php" class="btn">Voltar ao Perfil</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
