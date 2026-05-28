<?php
session_start();
include 'funcoes/conexaoBanco.php';

if (!isset($_SESSION['email'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $estado = $_POST['estado'];
    $cidade = $_POST['cidade'];
    $cep = $_POST['cep'];
    $logradouro = $_POST['logradouro'];
    $bairro = $_POST['bairro'];
    $numero = $_POST['numero'];
    $tipo_pagamento = $_POST['paymentMethod'];
    $valor_final = $_POST['total']; 

    $email = $_SESSION['email'];
    $query = $banco->prepare("SELECT usuario FROM usuarios WHERE email = ?");
    $query->bind_param('s', $email);
    $query->execute();
    $result = $query->get_result();
    $user = $result->fetch_assoc();
    $id_usuario = $user['usuario'];

    if (!$id_usuario) {
        echo "Usuário não encontrado.";
        exit();
    }

    $sql_endereco = "INSERT INTO endereco (estado, cidade, cep, logradouro, bairro, numero) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt_endereco = $banco->prepare($sql_endereco);
    $stmt_endereco->bind_param("ssssss", $estado, $cidade, $cep, $logradouro, $bairro, $numero);

    if (!$stmt_endereco->execute()) {
        echo "Erro ao salvar o endereço: " . $stmt_endereco->error;
        exit();
    }

    $id_endereco = $banco->insert_id;

    $sql_endereco_usuario = "INSERT INTO endereco_usuario (id_usuario, id_endereco) VALUES (?, ?)";
    $stmt_endereco_usuario = $banco->prepare($sql_endereco_usuario);
    $stmt_endereco_usuario->bind_param("ii", $id_usuario, $id_endereco);

    if (!$stmt_endereco_usuario->execute()) {
        echo "Erro ao associar o endereço com o usuário: " . $stmt_endereco_usuario->error;
        exit();
    }
    
    $sql_venda = "INSERT INTO venda (tipo_pagamento, data_venda, valor_final, id_endereco, id_usuario) VALUES (?, NOW(), ?, ?, ?)";
    $stmt_venda = $banco->prepare($sql_venda);
    $stmt_venda->bind_param("sdii", $tipo_pagamento, $valor_final, $id_endereco, $id_usuario);

    if ($stmt_venda->execute()) {
        //$id_venda = $banco->insert_id; 

        //$cartItems = json_decode($_POST['cart'], true);
        //foreach ($cartItems as $item) {
            //$id_produto = $item['id_produto'];
            //$quantidade = $item['quantidade'];
            //$preco = $item['preco'];

            //$sql_produto = "INSERT INTO item (id_venda, id_produto, quantidade, preco) VALUES (?, ?, ?, ?)";
            //$stmt_produto = $banco->prepare($sql_produto);
            //$stmt_produto->bind_param("iiii", $id_venda, $id_produto, $quantidade, $preco);
            //$stmt_produto->execute();

        //}

        echo "<script>
                alert('Pedido realizado com sucesso.');
                window.location.href = 'perfil.php'; 
              </script>";
    } else {
        echo "Erro ao realizar a venda.";
    }

    $stmt_venda->close();
    $stmt_endereco->close();
    $stmt_endereco_usuario->close();
    $stmt_produto->close();
    $banco->close();
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8" />
    <title>Marila Store - Finalização do Pedido</title>
    <link rel="stylesheet" type="text/css" href="css/marila.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="shortcut icon" href="IMG/favicon.png" type="image/x-icon">
    <style>
       h1 {
            text-align: center;
            font-weight: 600;
            margin-bottom: 30px;
        }

        .container-finalizar {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .itens-sacola, .form-finalizar {
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-bottom: 20px;
            width: 100%;
            max-width: 600px;
        }

        .itens-sacola h2, .form-finalizar h2 {
            color: #333;
            margin-bottom: 20px;
            text-align: center;
        }

        .campos-finalizar label {
            font-weight: 600;
            margin-bottom: 5px;
            color: #666;
        }

        .campos-finalizar input, .campos-finalizar select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .campos-finalizar input:focus, .campos-finalizar select:focus {
            border-color: #007bff;
            outline: none;
        }

        #payment-details {
            margin-top: 20px;
            padding: 20px;
            border: 1px solid #007bff;
            border-radius: 8px;
            background-color: #f0f8ff;
        }

        #cart-items {
            margin-bottom: 20px;
        }

        .cart-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
            padding: 15px;
            border-bottom: 1px solid #ddd;
        }

        .cart-item img {
            width: 80px;
            height: auto;
            margin-right: 15px;
            border-radius: 5px;
        }

        .btn-finalizar {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 12px;
            border-radius: 5px;
            width: 100%;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn-finalizar:hover {
            background-color: #0056b3;
        }

        @media (max-width: 768px) {
            .itens-sacola, .form-finalizar {
                width: 90%;
            }
        }
        }
    </style>
</head>
<body>
<div class="flex-row-container">
    <div id="roupas"><button type="button" class="btn"><a class="texto-menu" href="roupas.php">Roupas</a></button></div>
    <div id="roupas"><button type="button" class="btn"><a class="texto-menu" href="acessorios.php">Acessórios</a></button></div>
    <div id="roupas"><button type="button" class="btn"><a class="texto-menu" href="cosmeticos.php">Cosméticos</a></button></div>
    <div><button type="button" class="btn"><a href="home.php"><img src="IMG/icone.png" alt="logo" id="logo"></a></button></div>
    <div></div>
    <div><button type="button" class="btn"><a href="sacola.php"><img src="IMG/sacola.svg" alt="sacola" id="sacola"></a></button></div>
    <div><button type="button" class="btn"><a href="perfil.php"><img src="IMG/person (1).svg" alt="perfil" id="perfil"></a></button></div>
</div>

<div class="container-finalizar">
    <br>
    <h1>Finalização do Pedido</h1>

    <div class="itens-sacola" id="cart-items-section">
        <h2>Itens na Sacola</h2>
        <div id="cart-items"></div> 
        <div id="total-price"></div> <!-- Exibe o total aqui -->
    </div>

    <div class="form-finalizar">
        <h2>Endereço de Entrega</h2>
        <form id="order-form" action="" method="POST">
            <!-- Campos do formulário de endereço -->
            <input type="hidden" id="total-value" name="total" value="0"> <!-- Campo oculto para o total -->

            <div class="campos-finalizar">
                <label for="estado">Estado:</label>
                <input type="text" id="estado" name="estado" required>
            </div>
            <div class="campos-finalizar">
                <label for="cidade">Cidade:</label>
                <input type="text" id="cidade" name="cidade" required>
            </div>
            <div class="campos-finalizar">
                <label for="cep">CEP:</label>
                <input type="text" id="cep" name="cep" required>
            </div>
            <div class="campos-finalizar">
                <label for="logradouro">Logradouro:</label>
                <input type="text" id="logradouro" name="logradouro" required>
            </div>
            <div class="campos-finalizar">
                <label for="bairro">Bairro:</label>
                <input type="text" id="bairro" name="bairro" required>
            </div>
            <div class="campos-finalizar">
                <label for="numero">Número:</label>
                <input type="text" id="numero" name="numero" required>
            </div>
            <div class="campos-finalizar">
                <label for="cpf">CPF:</label>
                <input type="text" id="cpf" name="cpf" required>
            </div>

            <div class="campos-finalizar">
    <label for="payment-method">Forma de Pagamento:</label>
    <select id="payment-method" name="paymentMethod" onchange="togglePaymentFields()" required>
        <option value="">Selecione...</option>
        <option value="Crédito">Cartão de Crédito</option>
        <option value="Débito">Cartão de Débito</option>
        <option value="PIX">PIX</option>
        <option value="Boleto">Boleto</option>
    </select>
</div>

<!-- Detalhes do Cartão de Crédito/Débito -->
<div id="card-details" style="display: none;">
    <h3>Dados do Cartão</h3>
    <div class="campos-finalizar">
        <label for="card-number">Número do Cartão:</label>
        <input type="text" id="card-number" name="cardNumber" maxlength="16" placeholder="1234 5678 9012 3456">
    </div>
    <div class="campos-finalizar">
        <label for="card-name">Nome no Cartão:</label>
        <input type="text" id="card-name" name="cardName" placeholder="Nome como está no cartão">
    </div>
    <div class="campos-finalizar">
        <label for="card-expiry">Validade:</label>
        <input type="text" id="card-expiry" name="cardExpiry" maxlength="5" placeholder="MM/AA">
    </div>
    <div class="campos-finalizar">
        <label for="card-cvv">CVV:</label>
        <input type="text" id="card-cvv" name="cardCVV" maxlength="3" placeholder="Ex: 123">
    </div>
</div>

<!-- Detalhes para PIX ou Boleto -->
<div id="pix-boleto-details" style="display: none;">
    <h3>Pagamento por PIX ou Boleto</h3>
    <p>Escaneie o QR Code abaixo para finalizar a compra:</p>
    <img src="IMG/QRCode.png" alt="QR Code" style="width: 200px; height: 200px;">
</div>

            <button type="submit" class="btn-finalizar">Finalizar Pedido</button>
        </form>
    </div>
</div>

<script>
// Função para exibir ou ocultar os campos de acordo com a forma de pagamento selecionada
function togglePaymentFields() {
        const paymentMethod = document.getElementById('payment-method').value;
        const cardDetails = document.getElementById('card-details');
        const pixBoletoDetails = document.getElementById('pix-boleto-details');

        // Mostrar ou ocultar campos de cartão e PIX/Boleto
        if (paymentMethod === 'Crédito' || paymentMethod === 'Débito') {
            cardDetails.style.display = 'block';
            pixBoletoDetails.style.display = 'none';
        } else if (paymentMethod === 'PIX' || paymentMethod === 'Boleto') {
            cardDetails.style.display = 'none';
            pixBoletoDetails.style.display = 'block';
        } else {
            cardDetails.style.display = 'none';
            pixBoletoDetails.style.display = 'none';
        }
    }


    function getCartItems() {
        const cart = localStorage.getItem('cart');
        return cart ? JSON.parse(cart) : [];
    }

    function renderCartItems() {
        const cartItems = getCartItems();
        const cartItemsDiv = document.getElementById('cart-items');
        const totalPriceDiv = document.getElementById('total-price');

        let total = 0;

        if (cartItems.length === 0) {
            cartItemsDiv.innerHTML = '<p>Sua sacola está vazia.</p>';
        } else {
            cartItems.forEach(item => {
                const itemTotal = item.preco * item.quantidade;
                total += itemTotal;

                cartItemsDiv.innerHTML += ` 
                    <div class="cart-item">
                        <div class="item-info">
                            <img src="${item.imagem}" class="img-thumbnail" alt="${item.nome}" style="width: 100px; height: auto;">
                            <p><strong>${item.nome}</strong></p>
                            <p>Preço: R$ ${Number(item.preco).toFixed(2).replace('.', ',')}</p>
                            <p>Quantidade: ${Number(item.quantidade)}</p>
                        </div>
                    </div>
                `;
            });
        }

        totalPriceDiv.innerHTML = `<p><strong>Total: R$ ${total.toFixed(2).replace('.', ',')}</strong></p>`;

        const totalField = document.getElementById('total-value');
        totalField.value = total.toFixed(2);
    }

    function finalizarCompra() {
        const cart = JSON.parse(localStorage.getItem('cart')) || [];

        if (cart.length === 0) {
            alert("Sua sacola está vazia.");
            return;
        }

        // Envia os dados da compra para o servidor
        fetch('finalizarCompra.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(cart)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert("Compra finalizada com sucesso!");
                localStorage.clear(); 
            } else {
                alert("Ocorreu um erro ao finalizar a compra.");
            }
        });
    }
    

    window.onload = function() {
        renderCartItems();
    }
</script>

</body>
</html>
