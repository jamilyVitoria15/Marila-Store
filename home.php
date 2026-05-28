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
  
  <?php
    require_once "funcoes/conexaoBanco.php";

    $sql="select cod, nome, preco, categoria, imagem from produto where categoria = 'n' order by nome;";
                                         
    $busca = $banco->query($sql);
?>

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
    
    <p></p>

    <div class="banner-inicio"><img src="IMG/BANNER-INICIO2.png" alt=""></div>
  <p></p>
  <div id="tituloNovidades">NOVIDADES</div>

  <br>

  <div class="roupas-container">
    <?php
    if (!$busca) {       
      echo "Infelizmente a busca deu errado.";
  } else {
      if ($busca->num_rows == 0) {
          echo "Nenhum registro encontrado.";
      } else {
          while ($dados = $busca->fetch_object()) {
              echo "<div class='card' style='width: 18rem;'>";
              echo "  <a href='detalhe.php?cod=" . urlencode($dados->cod) . "'>";
              echo "    <img src='" . htmlspecialchars($dados->imagem) . "' class='card-img-top' alt='" . htmlspecialchars($dados->nome) . "'>";
              echo "    <div class='card-body'>";
              echo "      <h5 class='card-title'>" . htmlspecialchars($dados->nome) . "</h5>";
             
              echo "    </div>";
              echo "  </a>";
              echo "</div>";   
          }
      }
  }
?>
</div>
  <div id="seta_veja-mais"><a href="roupas.php">Veja mais<img src="IMG/arrow-right-1.svg" alt="Veja Mais"></a></div>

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