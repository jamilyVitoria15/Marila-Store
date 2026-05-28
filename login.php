<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/login.css">
    <link rel="shortcut icon" href="IMG/favicon.png" type="image/x-icon">
    <title>Login</title>
</head>
<body>

<div class="form-container" id="loginForm">
    <h2>Login</h2>
    <form method="POST" action="login.php">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" required>

            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" required>

            <button type="submit">Entrar</button>
            <p class="switch-form">Não tem uma conta? <a href="#" id="switchToSignup">Cadastrar</a></p>
    </form>
</div>

<div class="form-container" id="signupForm" style="display: none;">
            <h2>Cadastro</h2>
            <form method="POST" action="cadastro.php">
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" required>

                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" required>

                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" required>

                <button type="submit">Cadastrar</button>
                <p class="switch-form">Já tem uma conta? <a href="#" id="switchToLogin">Entrar</a></p>
            </form>
        </div>
    </div>

<?php
session_start();
include 'funcoes/conexaoBanco.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    $sql = "SELECT * FROM usuarios WHERE email='$email'";
    $result = $banco->query($sql);

    if($result->num_rows == 1){
        $dados = $result->fetch_assoc();
        if(password_verify($_POST['senha'], $dados["senha"])){
            session_start();
            $_SESSION['email'] = $dados["email"];
            $_SESSION['usuario'] = $dados["usuario"];
            header("location:perfil.php");
        }else{
            echo "Usuario ou senha inválidos";
        }
        
    }

        $banco->close();
    } 

    

?>

<script>
        document.getElementById('switchToSignup').addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('loginForm').style.display = 'none';
            document.getElementById('signupForm').style.display = 'block';
        });

        document.getElementById('switchToLogin').addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('signupForm').style.display = 'none';
            document.getElementById('loginForm').style.display = 'block';
        });
    </script>

</body>
</html>