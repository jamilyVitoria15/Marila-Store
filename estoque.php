<?php
$senha = '151030'; 

// Autenticação
if (!isset($_SERVER['PHP_AUTH_USER']) || $_SERVER['PHP_AUTH_PW'] !== $senha) {
    header('WWW-Authenticate: Basic realm="Área Restrita"');
    header('HTTP/1.0 401 Unauthorized');
    echo 'Você deve fornecer uma senha válida!';
    exit;
}

include 'funcoes/conexaoBanco.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $nome = $_POST['nome'];
    $categoria = $_POST['categoria'];
    $preco = $_POST['preco'];
    $descricao = $_POST['descricao'];
    $imagem = null;

    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $file_name = $_FILES['imagem']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        // Armazene a imagem no diretório correto
        $imagem = "IMG/" . $file_name; 
        move_uploaded_file($_FILES['imagem']['tmp_name'], $imagem);
    }

    // Insere o produto na tabela `produto` com a descrição
    $sql = "INSERT INTO produto (nome, categoria, preco, descricao, imagem) VALUES ('$nome', '$categoria', '$preco', '$descricao', '$imagem')";
    
    if ($banco->query($sql)) {
        $produto_id = $banco->insert_id; // Obtém o ID do produto recém-inserido
        
        // Insere cada tamanho e quantidade na tabela `estoque_tamanho`
        if (isset($_POST['tamanho']) && isset($_POST['quantidade'])) {
            $tamanhos = $_POST['tamanho'];
            $quantidades = $_POST['quantidade'];
            
            for ($i = 0; $i < count($tamanhos); $i++) {
                $tamanho = $tamanhos[$i];
                $quantidade = $quantidades[$i];
                
                $sql_estoque = "INSERT INTO estoque_tamanho (quantidade, tamanho, id_produto) VALUES ('$quantidade', '$tamanho', $produto_id)";
                $banco->query($sql_estoque);
            }
        }
        
        echo "<p>Produto adicionado com sucesso.</p>";
    } else {
        echo "<p>Erro ao adicionar produto: " . $banco->error . "</p>";
    }
}
    

if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);

    $sql_delete_estoque = "DELETE FROM estoque_tamanho WHERE id_produto = $delete_id";
    if ($banco->query($sql_delete_estoque)) {
       
        $sql_delete_produto = "DELETE FROM produto WHERE cod = $delete_id";
        if ($banco->query($sql_delete_produto)) {
            echo "<p>Produto excluído com sucesso.</p>";
        } else {
            echo "<p>Erro ao excluir produto: " . $banco->error . "</p>";
        }
    } else {
        echo "<p>Erro ao excluir registros de estoque: " . $banco->error . "</p>";
    }
}

// Atualizar a quantidade de um produto
if (isset($_GET['update_id']) && isset($_GET['action']) && isset($_GET['quantidade'])) {
    $update_id = intval($_GET['update_id']);
    $action = $_GET['action'];
    $quantidade = intval($_GET['quantidade']);
    
    if ($action == 'increase') {
        $quantidade++;
    } elseif ($action == 'decrease' && $quantidade > 0) {
        $quantidade--;
    }

    // Atualizar a quantidade no banco
    $sql_update = "UPDATE estoque_tamanho SET quantidade = ? WHERE id_produto = ?";
    $stmt_update = $banco->prepare($sql_update);
    $stmt_update->bind_param("ii", $quantidade, $update_id);
    $stmt_update->execute();

    echo "<p>Quantidade atualizada com sucesso.</p>";
}

// Consultar produtos
$sql = "
    SELECT p.cod, p.nome, p.categoria, p.preco, p.imagem, et.quantidade, et.tamanho
    FROM produto p
    LEFT JOIN estoque_tamanho et ON p.cod = et.id_produto
";
$result = $banco->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Estoque</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        h1 {
            color: #000
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        img {
            max-width: 100px;
            height: auto;
        }

        .form-container {
            margin-top: 20px;
            padding: 20px;
            border: 1px solid black;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }

        .btn-submit {
            background-color: #28a745;
            color: #fff;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 5px;
            font-size: 1em;
        }

        .btn-submit:hover {
            background-color: #218838;
        }

        .btn-delete {
            background-color: #dc3545;
            color: #fff;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            border-radius: 5px;
        }

        .btn-delete:hover {
            background-color: #c82333;
        }

        .btn-update {
            background-color: gray;
            color: #fff;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            border-radius: 5px;
            font-size: 20px;
        }

        .btn-update:hover {
            background-color: #0056b3;
        }
        a{
            text-decoration: none !important;
        }
    </style>
</head>
<body>
    <h1>Controle de Estoque</h1>

    <div class="form-container">
    <h2>Adicionar Novo Produto</h2>
    <form method="POST" action="" enctype="multipart/form-data">
        <div class="form-group">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" required>
        </div>
        <div class="form-group">
                <label for="categoria">Categoria:</label>
                <select id="categoria" name="categoria" required>
                    <option value="">Selecione uma categoria</option>
                    <option value="r">Roupas</option>
                    <option value="c">Cosméticos</option>
                    <option value="a">Acessórios</option>
                </select>
            </div>
        <div class="form-group">
            <label for="preco">Preço:</label>
            <input type="text" id="preco" name="preco" required>
        </div>
        <div class="form-group">
            <label for="descricao">Descrição:</label>
            <textarea id="descricao" name="descricao" rows="4" required></textarea>
        </div>
        <div class="form-group">
            <label for="imagem">Imagem:</label>
            <input type="file" id="imagem" name="imagem" accept="image/*" required>
        </div>

        <!-- Campos para tamanhos e quantidades -->
        <div id="tamanhos-container">
            <h3>Tamanhos e Quantidades</h3>
            <div class="tamanho-group">
                <label for="tamanho[]">Tamanho:</label>
                <input type="text" name="tamanho[]" required>
                
                <label for="quantidade[]">Quantidade:</label>
                <input type="text" name="quantidade[]" required>
            </div>
        </div>
        <button type="button" onclick="addSizeField()">Adicionar Tamanho</button>
        <br><br>
        
        <button type="submit" name="add_product" class="btn-submit">Adicionar Produto</button>
    </form>
</div>

<script>
    function addSizeField() {
        const container = document.getElementById("tamanhos-container");
        const div = document.createElement("div");
        div.classList.add("tamanho-group");
        div.innerHTML = `
            <label for="tamanho[]">Tamanho:</label>
            <input type="text" name="tamanho[]" required>
            
            <label for="quantidade[]">Quantidade:</label>
            <input type="text" name="quantidade[]" required>
        `;
        container.appendChild(div);
    }
</script>

<br>
    <?php if ($result->num_rows > 0) { ?>
        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Categoria</th>
                    <th>Preço</th>
                    <th>Imagem</th>
                    <th>Tamanho</th>
                    <th>Quantidade</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($produto = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $produto['nome'] ?></td>
                    <td><?= $produto['categoria'] ?></td>
                    <td><?= number_format($produto['preco'], 2, ',', '.') ?></td>
                    <td><img src="<?= $produto['imagem'] ?>" alt="<?= $produto['nome'] ?>" width="50"></td>
                    <td><?= $produto['tamanho'] ?></td>
                    <td>
                        <?= $produto['quantidade'] ?>
                        <a href="?update_id=<?= $produto['cod'] ?>&action=increase&quantidade=<?= $produto['quantidade'] ?>" class="btn-update">+</a>
                        <a href="?update_id=<?= $produto['cod'] ?>&action=decrease&quantidade=<?= $produto['quantidade'] ?>" class="btn-update">-</a>
                    </td>
                    <td>
                        <a href="?delete_id=<?= $produto['cod'] ?>" class="btn-delete">Excluir</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    <?php } else { ?>
        <p>Nenhum produto encontrado.</p>
    <?php } ?>

    <?php $banco->close(); ?>
</body>
</html>
