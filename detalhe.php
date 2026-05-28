<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8" />
    <title>Detalhes do Produto</title>
    <link rel="stylesheet" type="text/css" href="css/marila.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="shortcut icon" href="IMG/favicon.png" type="image/x-icon">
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

<?php
require_once "funcoes/conexaoBanco.php";

if (isset($_GET['cod'])) {
    $cod = intval($_GET['cod']);
    
    // Consulta o produto e suas informações básicas
    $sql_produto = "SELECT cod, nome, preco, categoria, descricao, imagem FROM produto WHERE cod = $cod;";
    $resultado_produto = $banco->query($sql_produto);
    
    if ($resultado_produto && $resultado_produto->num_rows > 0) {
        $produto = $resultado_produto->fetch_object();
        
        // Consulta os tamanhos e quantidades disponíveis para o produto específico
        $sql_tamanhos = "SELECT tamanho, quantidade FROM estoque_tamanho WHERE id_produto = $cod";
        $resultado_tamanhos = $banco->query($sql_tamanhos);
        $tamanhos_disponiveis = [];
        
        if ($resultado_tamanhos && $resultado_tamanhos->num_rows > 0) {
            while ($tamanho = $resultado_tamanhos->fetch_object()) {
                $tamanhos_disponiveis[] = $tamanho;
            }
        }
?>

<!-- Exibe os detalhes do produto e as opções de tamanho -->
<div class="container mt-5">
    <div class="row">
        <div class="col-md-6">
            <img src="<?php echo $produto->imagem; ?>" class="img-fluid" alt="<?php echo $produto->nome; ?>">
        </div>
        <div class="col-md-6">
            <h1><?php echo $produto->nome; ?></h1>
            <p>Preço: R$ <?php echo number_format($produto->preco, 2, ',', '.'); ?></p>
            
            <label for="tamanho">Tamanho:</label>
            <select id="tamanho" class="form-select" style="width: 100px;">
                <?php foreach ($tamanhos_disponiveis as $tamanho): ?>
                    <option value="<?php echo $tamanho->tamanho; ?>">
                        <?php echo $tamanho->tamanho; ?> - Disponível: <?php echo $tamanho->quantidade; ?>
                    </option>
                <?php endforeach; ?>
            </select>
            
            <label for="quantidade">Quantidade:</label>
            <select id="quantidade" class="form-select" style="width: 100px;">
                <?php for ($i = 1; $i <= 10; $i++): ?>
                    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                <?php endfor; ?>
            </select>

            <div class="text-descricao">
                <?php echo $produto->descricao; ?>
            </div>
            <br>
            <button class="btn btn-primary" onclick="addToCart('<?php echo $produto->cod; ?>', '<?php echo addslashes($produto->nome); ?>', '<?php echo $produto->preco; ?>', '<?php echo $produto->imagem; ?>', document.getElementById('quantidade').value, document.getElementById('tamanho').value)">Adicionar à Sacola</button>
        </div>
    </div>
</div>
<?php
    } else {
        echo "<p>Produto não encontrado.</p>";
    }
} else {
    echo "<p>Produto não especificado.</p>";
}
?>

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

<script>
    function addToCart(cod, nome, preco, imagem, quantidade, tamanho) {
    fetch('verificarLogin.php')
        .then(response => response.json())
        .then(data => {
            if (data.loggedIn) {
                // Verifica a quantidade disponível no estoque
                fetch('verificarEstoque.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ cod: cod, tamanho: tamanho })
                })
                .then(response => response.json())
                .then(estoque => {
                    const quantidadeDisponivel = estoque.quantidade;

                    // Verifica se a quantidade desejada é maior que a disponível
                    if (quantidade > quantidadeDisponivel) {
                        alert("Quantidade solicitada não disponível no estoque.");
                        return;
                    }

                    // Adiciona o produto ao carrinho
                    let cart = JSON.parse(localStorage.getItem('cart')) || [];
                    const product = { cod, nome, preco, imagem, quantidade, tamanho };

                    // Verifica se o item já existe no carrinho
                    const existingProductIndex = cart.findIndex(item => item.cod === cod && item.tamanho === tamanho);
                    if (existingProductIndex > -1) {
                        alert("Este produto e tamanho já estão na sacola.");
                        return;
                    }

                    cart.push(product);
                    localStorage.setItem('cart', JSON.stringify(cart));
                    alert("Produto adicionado à sacola!");
                });
            } else {
                alert("Você precisa estar logado para adicionar produtos à sacola.");
            }
        });
}

</script>

</body>
</html>
