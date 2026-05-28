<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8" />
    <title>Marila Store</title>
    <link rel="stylesheet" type="text/css" href="css/marila.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="shortcut icon" href="IMG/favicon.png" type="image/x-icon">
</head>
<body>
<div class="flex-row-container">
    <div id="roupas"><button type="button" class="btn"><a class="texto-menu" href="roupas.php"><text class="texto-menu">Roupas</text></a></button></div>
    <div id="roupas"><button type="button" class="btn"><a class="texto-menu" href="acessorios.php"><text class="texto-menu">Acessórios</text></a></button></div>
    <div id="roupas"><button type="button" class="btn"><a class="texto-menu" href="cosmeticos.php"><text class="texto-menu">Cosméticos</text></a></button></div>
    <div><button type="button" class="btn"><a href="home.php"><img src="IMG/icone.png" alt="logo" id="logo"></a></button></div>
    <div></div>
    <div><button type="button" class="btn"><a href="sacola.php"><img src="IMG/sacola.svg" alt="sacola" id="sacola"></a></button></div>
    <div><button type="button" class="btn"><a href="perfil.php"><img src="IMG/person (1).svg" alt="perfil" id="perfil"></a></button></div>
  </div>

<?php
include 'funcoes/conexaoBanco.php';

if (!isset($_SESSION['email'])) {
    header('Location: login.php');
    exit();
}

$userEmail = $_SESSION['email'];
$sql = "SELECT * FROM usuarios WHERE email = ?";
$stmt = $banco->prepare($sql);
$stmt->bind_param("s", $userEmail);
$stmt->execute();
$user_result = $stmt->get_result();
$usuario = $user_result->fetch_assoc();

if (!$usuario) {
    echo "Usuário não encontrado.";
    exit();
}

$usuario_id = $usuario['usuario']; 

// Obter pedidos do usuário
$sql_orders = "SELECT * FROM venda WHERE id_usuario = ?";
$stmt_orders = $banco->prepare($sql_orders);
$stmt_orders->bind_param("i", $usuario_id); // "i" porque id_usuario é um inteiro
$stmt_orders->execute();
$orders_result = $stmt_orders->get_result();
?>

<div class="profile-container">
    <div class="profile-info">
        <h2>Informações do Perfil</h2>
        <p><strong>Nome:</strong> <?php echo htmlspecialchars($usuario['nome']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($usuario['email']); ?></p>
    </div>

  <div class="orders-info">
    <h2>Meus Pedidos</h2>
    <table>
        <thead>
            <tr>
                <th>ID do Pedido</th>
                <th>Data</th>
                <th>Forma de Pagamento</th>
                <th>Valor</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($orders_result && $orders_result->num_rows > 0): ?>
                <?php while ($order = $orders_result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($order['cod']); ?></td>
                    <td><?php echo date('d/m/Y', strtotime($order['data_venda'])); ?></td>
                    <td><?php echo htmlspecialchars($order['tipo_pagamento']); ?></td>
                    <td>R$ <?php echo number_format($order['valor_final'], 2, ',', '.'); ?></td>    
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">Nenhum pedido encontrado.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</div>

<div class="logout-container">
    <form action="logout.php" method="post">
        <button type="submit" class="btn btn-danger">Sair</button>
    </form>
</div>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<footer>
    <p>&copy; 2024 - Todos os direitos reservados</p>
    <nav>
        <ul>
            <li><a href="https://maps.app.goo.gl/o7mYNqChMUwoHaer5">Loja física</a></li>
            <li><a href="https://www.instagram.com/marila.store?igsh=NmJrOTFxOTlwcHBp">Instagram</a></li>
            <li><a href="https://wa.me/message/HJAGJGURWJWSA1">Contato</a></li>
            <li><a href="perguntasFrequentes.php">Perguntas frequentes</a></li>
        </ul>
    </nav>
</footer>

</body>
</html>
