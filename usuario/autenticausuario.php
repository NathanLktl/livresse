<?php
session_start();
ob_start(); 
if (!isset($_SESSION['usuario_id'])) {
    header(header: 'Location: loginusuario.php');
    exit;
}

include '../bd.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $senha = trim(string: $_POST['senha']);

    if (empty($senha)) {
        $message = 'Por favor, insira sua senha para autenticação.';
    } else {
        try {
            $conn = new PDO(dsn: "mysql:host=$host;dbname=$dbname", username: $user, password: $password);
            $conn->setAttribute(attribute: PDO::ATTR_ERRMODE, value: PDO::ERRMODE_EXCEPTION);

            $usuarioId = $_SESSION['usuario_id'];
            $sql = "SELECT Senha FROM Usuario WHERE IDUsuario = :usuarioId";
            $stmt = $conn->prepare(query: $sql);
            $stmt->bindParam(param: ':usuarioId', var: $usuarioId, type: PDO::PARAM_INT);
            $stmt->execute();

            $usuario = $stmt->fetch(mode: PDO::FETCH_ASSOC);

            if ($usuario && password_verify(password: $senha, hash: $usuario['Senha'])) {

                // Atualiza o status de autenticação no banco
                $sqlUpdate = "UPDATE Usuario SET Autenticacao = 1 WHERE IDUsuario = :usuarioId";
                $stmtUpdate = $conn->prepare(query: $sqlUpdate);
                $stmtUpdate->bindParam(param: ':usuarioId', var: $usuarioId, type: PDO::PARAM_INT);
                $stmtUpdate->execute();

                if ($stmtUpdate->rowCount() > 0) {
                    header(header: 'Location: perfilusuario.php');
                    exit;
                } else {
                    $message = 'Erro ao autenticar.';
                }
            } else {
                $message = 'Senha incorreta. Tente novamente.';
            }
        } catch (PDOException $e) {
            die("Erro no banco de dados: " . $e->getMessage());
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autenticação</title>
    <link rel="stylesheet" href="../styles/estilousuario/estilousuario.css">
</head>
<body>
    <div class="container">
        <h1>Autenticação da Conta</h1>
        <?php if (!empty($message)): ?>
            <p class="error"><?php echo htmlspecialchars(string: $message); ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <div>
                <label for="senha">Por favor, insira novamente sua senha:</label>
                <input type="password" name="senha" id="senha" required>
            </div>
            <div>
                <button type="submit">Autenticar Conta</button>
            </div>
        </form>
    </div>
</body>
</html>
