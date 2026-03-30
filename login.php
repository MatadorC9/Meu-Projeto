<?php
include('conexao.php');

// 1. Inicia a sessão no topo para o PHP reconhecer o usuário em todas as páginas
if(!isset($_SESSION)) {
    session_start();
}

if(isset($_POST['login_user'])) {
    
    // Proteção básica contra SQL Injection
    $login = $mysqli->real_escape_string($_POST['login_user']);
    $senha = $_POST['senha_user'];

    // Busca o usuário pelo e-mail e senha
    $sql_code = "SELECT * FROM usuarios WHERE email = '$login' AND senha = '$senha'";
    $sql_query = $mysqli->query($sql_code) or die("Falha na execução do código SQL: " . $mysqli->error);

    $quantidade = $sql_query->num_rows;

    if($quantidade == 1) {
        
        // 2. Extrai os dados do usuário encontrado no banco
        $usuario = $sql_query->fetch_assoc();

        // 3. Salva os dados na Sessão do Navegador
        $_SESSION['id'] = $usuario['id'];
        
        // Se a coluna 'nome' existir, salva o nome. Se não, salva o e-mail como padrão.
        $_SESSION['nome'] = $usuario['nome'] ?? $usuario['email'];

        // 4. Redireciona para o Painel de Administrador
        header("Location: forum.php");
        exit(); 

    } else {
        // Alerta caso os dados estejam errados
        echo "<script>alert('Falha ao logar! E-mail ou senha incorretos.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manifest.club | Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
        <h2>Manifest</h2>
        
        <form action="" method="POST">
            <div class="input-group">
                <label for="LOGIN">Login (E-mail)</label>
                <input type="text" name="login_user" id="LOGIN" placeholder="Digite seu e-mail" required />
            </div>

            <div class="input-group">
                <label for="PASSWORD">Senha</label>
                <input type="password" name="senha_user" id="PASSWORD" placeholder="Digite sua senha" required />
            </div>

            <button type="submit">Entrar</button>
        </form>
        
        <p style="text-align: center; margin-top: 15px;">
            <a href="cadastro.php" style="color: #3498db; text-decoration: none;">Criar uma conta nova</a>
        </p>
    </div>
</body>
</html>