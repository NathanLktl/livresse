<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header(header: 'Location: loginusuario.php');
    exit;
}

include '../bd.php';

$message = '';
$usuarioId = $_SESSION['usuario_id'];

try {
    $conn = new PDO(dsn: "mysql:host=$host; dbname=$dbname", username: $user, password: $password);
    $conn->setAttribute(attribute: PDO::ATTR_ERRMODE, value: PDO::ERRMODE_EXCEPTION);

    $sql = "SELECT Nome, Email, Telefone, Senha FROM Usuario WHERE IDUsuario = :id";
    $stmt = $conn->prepare(query: $sql);
    $stmt->bindParam(param: ':id', var: $usuarioId);
    $stmt->execute();

    $usuario = $stmt->fetch(mode: PDO::FETCH_ASSOC);

    if (!$usuario) {
        $message = 'Usuário não encontrado.';
        exit;
    }
} catch (PDOException $e) {
    $message = 'Erro: ' . $e->getMessage();
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['excluir'])) {
        try {
            $sql = "DELETE FROM Usuario WHERE IDUsuario = :id";
            $stmt = $conn->prepare(query: $sql);
            $stmt->bindParam(param: ':id', var: $usuarioId);

            if ($stmt->execute()) {
                session_destroy();
                header(header: 'Location: ../index.php?mensagem=Perfil excluído com sucesso!');
                exit;
            } else {
                $message = 'Erro ao excluir o perfil.';
            }
        } catch (PDOException $e) {
            $message = 'Erro: ' . $e->getMessage();
        }
    } else {
        $nome = trim(string: $_POST['nome']);
        $email = trim(string: $_POST['email']);
        $telefone = trim(string: $_POST['telefone']);
        $novaSenha = trim(string: $_POST['senha']);
        $confirmarSenha = trim(string: $_POST['confirmar_senha']);

        if (empty($nome) || empty($email) || empty($telefone)) {
            $message = 'Por favor, preencha todos os campos obrigatórios.';
        } else if (!empty($novaSenha) && $novaSenha !== $confirmarSenha) {
            $message = 'As senhas não coincidem. Por favor, tente novamente.';
        } else {
            try {
                $sql = "UPDATE Usuario SET Nome = :nome, Email = :email, Telefone = :telefone";
                
                if (!empty($novaSenha)) {
                    $sql .= ", Senha = :senha";
                }
                
                $sql .= " WHERE IDUsuario = :id";

                $stmt = $conn->prepare(query: $sql);
                $stmt->bindParam(param: ':nome', var: $nome);
                $stmt->bindParam(param: ':email', var: $email);
                $stmt->bindParam(param: ':telefone', var: $telefone);
                $stmt->bindParam(param: ':id', var: $usuarioId);

                if (!empty($novaSenha)) {
                    $senhaCriptografada = password_hash(password: $novaSenha, algo: PASSWORD_DEFAULT);
                    $stmt->bindParam(param: ':senha', var: $senhaCriptografada);
                }

                if ($stmt->execute()) {
                    $_SESSION['usuario_nome'] = $nome;
                    header(header: 'Location: perfilusuario.php');
                    exit;
                } else {
                    $message = 'Erro ao atualizar as informações.';
                }
            } catch (PDOException $e) {
                $message = 'Erro: ' . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../styles/estilousuario/estiloedicao.css">
    <style>
        
    </style>
    <title>Editar Perfil</title>
</head>
<body>
    <div class="container">
        <h1>Editar Perfil</h1>
        <?php if (!empty($message)): ?>
            <p><?php echo htmlspecialchars(string: $message); ?></p>
        <?php endif; ?>
        <form method="POST" action="">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" name="nome" id="nome" value="<?php echo htmlspecialchars(string: $usuario['Nome']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" name="email" id="email" value="<?php echo htmlspecialchars(string: $usuario['Email']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="telefone">Telefone:</label>
                <input type="text" name="telefone" id="telefone" value="<?php echo htmlspecialchars(string: $usuario['Telefone']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="senha">Nova Senha:</label>
                <input type="password" name="senha" id="senha">
            </div>
            
            <div class="form-group">
                <label for="confirmar_senha">Confirmar Nova Senha:</label>
                <input type="password" name="confirmar_senha" id="confirmar_senha" placeholder="Confirme a nova senha">
            </div>
            
            <div class="actions">
                <button type="submit">Salvar</button>
                <a href="perfilusuario.php">Cancelar Alterações</a>
                <button type="submit" name="excluir" class="btn-excluir" onclick="return confirm('Tem certeza que deseja excluir o perfil? Você perderá seus livros e terá que se cadastrar novamente.')">Excluir Perfil</button>
            </div>
        </form>
    </div>
</body>
</html>
