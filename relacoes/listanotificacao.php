<?php
session_start();
include '../bd.php';

try {
    $conn = new PDO(dsn: "mysql:host=$host;dbname=$dbname", username: $user, password: $password);
    $conn->setAttribute(attribute: PDO::ATTR_ERRMODE, value: PDO::ERRMODE_EXCEPTION);

    $usuarioLogadoId = isset($_SESSION['usuario_id']) ? $_SESSION['usuario_id'] : 0;

    $sqlNotificacoes = "SELECT n.Mensagem, n.DataEnvio, n.NomeInteressado, n.EmailInteressado, l.Titulo 
                        FROM Notificacao n
                        INNER JOIN Livro l ON n.Livro_IDLivro = l.IDLivro
                        WHERE n.IDDonoLivro = :idDonoLivro
                        ORDER BY n.DataEnvio DESC";
    $stmtNotificacoes = $conn->prepare(query: $sqlNotificacoes);
    $stmtNotificacoes->bindParam(param: ':idDonoLivro', var: $usuarioLogadoId, type: PDO::PARAM_INT);
    $stmtNotificacoes->execute();

    $notificacoes = $stmtNotificacoes->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $erro = "Erro ao buscar notificações: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../styles/estilorelacoes/estilolinotif.css">
    <title>Notificações</title>
</head>
<body>
    <div class="container">
        <h1>Minhas Notificações</h1>
        <?php if (isset($erro)): ?>
            <p class="erro"><?php echo htmlspecialchars(string: $erro); ?></p>
        <?php elseif (empty($notificacoes)): ?>
            <p>Você não possui notificações.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($notificacoes as $notificacao): ?>
                    <li>
                        <p><strong>Livro:</strong> <?php echo htmlspecialchars(string: $notificacao['Titulo']); ?></p>
                        <p><strong>Mensagem:</strong> <?php echo htmlspecialchars(string: $notificacao['Mensagem']); ?></p>
                        <p><strong>Interessado:</strong> <?php echo htmlspecialchars(string: $notificacao['NomeInteressado']); ?></p>
                        <p><strong>E-mail:</strong> <?php echo htmlspecialchars(string: $notificacao['EmailInteressado']); ?></p>
                        <p><strong>Data:</strong> <?php echo htmlspecialchars(string: $notificacao['DataEnvio']); ?></p>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <a href="../usuario/perfilusuario.php" class="btn-voltar">Voltar ao Perfil</a>
    </div>
</body>
</html>

