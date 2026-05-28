<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8" />
    <title>Carrinho de Compras</title>
    <link rel="stylesheet" type="text/css" href="css/marila.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="shortcut icon" href="IMG/favicon.png" type="image/x-icon">
</head>
<?php
session_start();
include 'funcoes/conexaoBanco.php';

if (!isset($_SESSION['email'])) {
    header('Location: login.php');
    exit();
}
?>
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

<div class="container mt-5">
    
    <div id="cartItems" class="mt-4"></div>
    <div id="totalPrice" class="mt-4"></div>
    <div id="checkoutButtonContainer" class="mt-3"></div>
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
<footer class="mt-5">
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

<script>
   document.addEventListener("DOMContentLoaded", function() {
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    const cartItemsContainer = document.getElementById("cartItems");
    const totalPriceContainer = document.getElementById("totalPrice");
    const checkoutButtonContainer = document.getElementById("checkoutButtonContainer");

    function renderCart() {
        cartItemsContainer.innerHTML = "";
        totalPriceContainer.innerHTML = "";
        checkoutButtonContainer.innerHTML = ""; // Limpar o botão "Finalizar Compra"

        if (cart.length === 0) {
            cartItemsContainer.innerHTML = `
                <div id="tituloSacola">PARECE QUE SUA SACOLA ESTÁ VAZIA :(</div>
                <div id="novidades">Que tal dar uma olhadinha nas novidades?</div>
                <center><div class="confiraAqui"><a class="confiraAqui-texto" href="home.php">Confira aqui.</a></div></center>
            `;
            return;
        }

        let total = 0;

        cart.forEach((item, index) => {
            const itemTotal = item.preco * item.quantidade;
            total += itemTotal;

            const cartItemDiv = document.createElement("div");
            cartItemDiv.classList.add("cart-item");

            cartItemDiv.innerHTML = `
                <img src="${item.imagem}" alt="${item.nome}" style="width: 100px;">
                <div>
                    <h5>${item.nome}</h5>
                    <p>Preço: R$ ${parseFloat(item.preco).toFixed(2).replace('.', ',')}</p>
                    <p>Tamanho: ${item.tamanho}</p>
                    <p>Quantidade: ${item.quantidade}</p>
                    <p>Total: R$ ${itemTotal.toFixed(2).replace('.', ',')}</p>
                </div>
            `;

            const removeButton = document.createElement("button");
            removeButton.classList.add("btn", "btn-danger");
            removeButton.textContent = "Remover";
            removeButton.onclick = function() {
                removeFromCart(index);
            };

            cartItemDiv.appendChild(removeButton);
            cartItemsContainer.appendChild(cartItemDiv);

            const hr = document.createElement("hr");
            cartItemsContainer.appendChild(hr);
        });

        totalPriceContainer.innerHTML = `<h4>Total da Compra: R$ ${total.toFixed(2).replace('.', ',')}</h4>`;

        const finalizarCompraButton = document.createElement('button');
        finalizarCompraButton.classList.add('btn', 'btn-primary');
        finalizarCompraButton.textContent = 'Finalizar Compra';
        finalizarCompraButton.onclick = function() {
            window.location.href = 'finalizar-pedido.php';
        };
        checkoutButtonContainer.appendChild(finalizarCompraButton);
    }


    function removeFromCart(index) {
        cart.splice(index, 1);
        localStorage.setItem("cart", JSON.stringify(cart));
        renderCart();
    }

    renderCart();
});

</script>

</body>
</html>
