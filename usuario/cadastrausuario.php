<?php
session_start();
include '../bd.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim(string: $_POST['nome']);
    $email = trim(string: $_POST['email']);
    $senha = trim(string: $_POST['senha']);
    $telefone = trim(string: $_POST['telefone']);

    if (empty($nome) || empty($email) || empty($senha) || empty($telefone)) {
        $message = 'Por favor, preencha todos os campos.';
    } elseif (!preg_match(pattern: '/^\d{11}$/', subject: $telefone)) { 
        $message = 'O número de telefone deve conter 11 dígitos (DDD+número).';
    } elseif (!filter_var(value: $email, filter: FILTER_VALIDATE_EMAIL)) { 
        $message = 'Por favor, insira um e-mail válido.';
    } else {
        try {
            $conn = new PDO(dsn: "mysql:host=$host;dbname=$dbname", username: $user, password: $password);
            $conn->setAttribute(attribute: PDO::ATTR_ERRMODE, value: PDO::ERRMODE_EXCEPTION);
            $sqlCheck = "SELECT COUNT(*) FROM Usuario WHERE Email = :email";
            $stmtCheck = $conn->prepare(query: $sqlCheck);
            $stmtCheck->bindParam(param: ':email', var: $email);
            $stmtCheck->execute();

            if ($stmtCheck->fetchColumn() > 0) {
                $message = 'Usuário já cadastrado, faça login.';
                header(header: 'Location: loginusuario.php?message=usuarioexiste');
                exit;
            }

            $senhaHash = password_hash(password: $senha, algo: PASSWORD_DEFAULT);
            $sqlInsert = "INSERT INTO Usuario (Nome, Email, Senha, Telefone) VALUES (:nome, :email, :senha, :telefone)";
            $stmtInsert = $conn->prepare(query: $sqlInsert);
            $stmtInsert->bindParam(param: ':nome', var: $nome);
            $stmtInsert->bindParam(param: ':email', var: $email);
            $stmtInsert->bindParam(param: ':senha', var: $senhaHash);
            $stmtInsert->bindParam(param: ':telefone', var: $telefone);

            if ($stmtInsert->execute()) {
                $usuarioId = $conn->lastInsertId();
                $_SESSION['usuario_id'] = $usuarioId;
                $_SESSION['usuario_nome'] = $nome;

                header(header: "Location: autenticausuario.php");
                exit;
            } else {
                $message = 'Erro ao cadastrar o usuário, por favor tente novamente.';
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
    <title>Cadastro de Usuário</title>
    <link rel="stylesheet" href="../styles/estilousuario/estilousuario.css">
</head>
<body>
    <div class="container">
        <h1>Cadastro de Usuário</h1>
        <?php if (!empty($message)): ?>
            <p><?php echo htmlspecialchars(string: $message); ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <div>
                <label for="nome">Nome:</label>
                <input type="text" name="nome" id="nome" required>
            </div>

            <div>
                <label for="email">Email:</label>
                <input type="email" name="email" id="email" required>
            </div>

            <div>
                <label for="senha">Senha:</label>
                <input type="password" name="senha" id="senha" required>
            </div>

            <div>
                <label for="telefone">Telefone:</label>
                <input type="text" name="telefone" pattern="\d{11}" required>
            </div>

            <div>
                <button type="submit">Cadastrar</button>
            </div>
        </form>
    </div>
</body>
</html>
