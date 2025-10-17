<?php
function Gerahistorico($conn, $idUsuario): mixed {
    try {
        $sql = "
            SELECT h.Acao,l.Titulo,h.Detalhes,h.DataHora
            FROM Historico h
            LEFT JOIN Livro l ON h.IDLivro = l.IDLivro
            WHERE h.Usuario_IDUsuario = :idUsuario
            ORDER BY h.DataHora DESC
        ";

        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':idUsuario', $idUsuario, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        throw new Exception(message: "Erro ao buscar o histórico: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../styles/estilorelacoes/estilohistorico.css">
    <title>Histórico de Ações</title>
    <style>
        
    </style>
</head>
<body>
    <h1>Histórico de cadastros</h1>

    <?php
    session_start();

    if (!isset($_SESSION['usuario_id'])) {
        header(header: 'Location: loginusuario.php');
        exit;
    }

    include '../bd.php';

    try {
        $idUsuario = $_SESSION['usuario_id'];
        $conn = new PDO(dsn: "mysql:host=$host;dbname=$dbname", username: $user, password: $password);
        $conn->setAttribute(attribute: PDO::ATTR_ERRMODE, value: PDO::ERRMODE_EXCEPTION);

        $historico = Gerahistorico(conn: $conn, idUsuario: $idUsuario);
    } catch (Exception $e) {
        echo '<p>Erro ao carregar o histórico: ' . htmlspecialchars(string: $e->getMessage()) . '</p>';
        $historico = [];
    }
    ?>

    <table>
        <thead>
            <tr>
                <th>Ação</th>
                <th>Detalhes</th>
                <th>Data e Hora</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($historico)): ?>
                <?php foreach ($historico as $registro): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($registro['Acao']); ?></td>
                        <td><?php echo htmlspecialchars($registro['Detalhes']); ?></td>
                        <td><?php echo htmlspecialchars(date('d/m/Y H:i:s', strtotime($registro['DataHora']))); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">Nenhum histórico encontrado.</td>
                </tr>
            <?php endif; ?>

            <a href="../usuario/perfilusuario.php" class="btn-voltar">Voltar ao Perfil</a>
        </tbody>
    </table>
</body>
</html>
