<?php
session_start();

include '../bd.php'; 

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim(string: $_POST['email']);
    $senha = trim(string: $_POST['senha']);

    if (empty($email) || empty($senha)) {
        $message = 'Por favor, preencha todos os campos.';
    } else {
        try {
            $conn = new PDO(dsn: "mysql:host=$host; dbname=$dbname", username: $user, password: $password);
            $conn->setAttribute(attribute: PDO::ATTR_ERRMODE, value: PDO::ERRMODE_EXCEPTION);

            $sql = "SELECT * FROM Usuario WHERE Email = :email";
            $stmt = $conn->prepare(query: $sql);
            $stmt->bindParam(param: ':email', var: $email);
            $stmt->execute();

            $usuario = $stmt->fetch(mode: PDO::FETCH_ASSOC);

            if ($usuario && password_verify(password: $senha, hash: $usuario['Senha'])) {
                $_SESSION['usuario_id'] = $usuario['IDUsuario'];
                $_SESSION['usuario_nome'] = $usuario['Nome'];
                header(header: 'Location: perfilusuario.php');
                exit;
            } else {
                $message = 'Email ou senha inválidos.';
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
    <link rel="stylesheet" href="../styles/estilousuario/estilousuario.css">
    <title>Login</title>
</head>
<body>
    <div class="container">
        <h1>Login</h1>

        <?php if (isset($_GET['message']) && $_GET['message'] === 'usuarioexiste'): ?>    
        <script>
            alert('Este email já está cadastrado. Por favor, faça login.');
        </script>
        <?php endif; ?>

        <?php if (!empty($message)): ?>
            <p><?php echo htmlspecialchars(string: $message); ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required>
            <label for="senha">Senha:</label>
            <input type="password" name="senha" id="senha" required>
            <button type="submit">Entrar</button>
        </form>
    </div>
</body>
</html>
