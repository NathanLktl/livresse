<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header(header: 'Location: loginusuario.php');
    exit;
}

include '../bd.php';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", username: $user, password: $password);
    $conn->setAttribute(attribute: PDO::ATTR_ERRMODE, value: PDO::ERRMODE_EXCEPTION);

    $usuarioId = $_SESSION['usuario_id'];
    $sql = "SELECT Nome, Email, Telefone, Autenticacao FROM Usuario WHERE IDUsuario = :usuarioId";
    $stmt = $conn->prepare(query: $sql);
    $stmt->bindParam(param: ':usuarioId', var: $usuarioId, type: PDO::PARAM_INT);
    $stmt->execute();

    $usuario = $stmt->fetch(mode: PDO::FETCH_ASSOC);

    if (!$usuario) {
        session_destroy();
        header(header: 'Location: loginusuario.php?erro=usuario_nao_encontrado');
        exit;
    }

    if ($usuario['Autenticacao'] == 0) {
        header(header: 'Location: ../usuario/autenticausuario.php');
        exit;
    }

    try {
        $sqlNotificacoes = "SELECT n.IDNotificacao, n.Mensagem, n.DataEnvio, l.Titulo, u.Nome AS Interessado
                            FROM Notificacao n
                            INNER JOIN Livro l ON n.Livro_IDLivro = l.IDLivro
                            INNER JOIN Usuario u ON n.IDUsuarioInteressado = u.IDUsuario
                            WHERE n.IDDonoLivro = :usuarioLogadoId
                            ORDER BY n.DataEnvio DESC";
        $stmtNotificacoes = $conn->prepare(query: $sqlNotificacoes);
        $stmtNotificacoes->bindParam(param: ':usuarioLogadoId', var: $usuarioId, type: PDO::PARAM_INT);
        $stmtNotificacoes->execute();
        $notificacoes = $stmtNotificacoes->fetchAll(PDO::FETCH_ASSOC);
        $quantidadeNotificacoes = count(value: $notificacoes);

    } catch (PDOException $e) {
        $erroNotificacao = "Erro ao buscar notificações: " . $e->getMessage();
    }
    

} catch (PDOException $e) {
    die("Erro no banco de dados: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../styles/estilousuario/estiloperfil.css">
    <style> 

    </style>
    <title>Perfil do Usuário</title>
</head>
<body>
    <div class="perfil-container">
        <div class="icone-esquerdo">
            <a href="../relacoes/gerahistorico.php">
                <img src="../imgs/iconehistorico.png" alt="Histórico">
            </a>
        </div>

        <div class="icones">
            <a href="../relacoes/listanotificacao.php">
                <img src="../imgs/iconenotificacao.png" alt="Notificações">
                <?php if ($quantidadeNotificacoes > 0): ?>
                    <span class="notification-count"><?php echo $quantidadeNotificacoes; ?></span>
                <?php endif; ?>
            </a>
        </div>

        <h1>Bem-vindo, <?php echo htmlspecialchars(string: $usuario['Nome']); ?></h1>
        <p>Email: <?php echo htmlspecialchars(string: $usuario['Email']); ?></p>
        <p>Telefone: <?php echo htmlspecialchars(string: $usuario['Telefone']); ?></p>

        <div class="buttons">
            <a href="atualizausuario.php">Editar Perfil</a>

            <a href="../livro/cadastralivro.php">Adicionar Livro</a>

            <a href="../livro/meuslivros.php">Meus Livros</a>

            <a href="../livro/listalivro.php">Livros Disponíveis</a>
            
            <a href="../index.php" class="logout">Sair</a>
        </div>
    </div>
</body>
</html>
