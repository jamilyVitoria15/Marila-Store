<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<section style="background-color: #eee;">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-8 col-lg-6 col-xl-4">
        <div class="card text-black">
          <i class="fab fa-apple fa-lg pt-3 pb-1 px-3"></i>
          <img src="<?php echo $produto->imagem; ?>"
            class="card-img-top" alt="" />
          <div class="card-body">
            <div class="text-center">
              <h5 class="card-title"><?php echo $produto->nome; ?></h5>
              <p class="text-muted mb-4"><?php echo $produto->nome; ?></p>
            </div>
            <div>
              <div class="d-flex justify-content-between">
                <span>tamanho</span><span>$5,999</span>
              </div>
              <div class="d-flex justify-content-between">
                <span>quantidade</span><span>$999</span>
              </div>
              <div class="d-flex justify-content-between">
                <span>Vesa Mount Adapter</span><span>$199</span>
              </div>
            </div>
            <div class="d-flex justify-content-between total font-weight-bold mt-4">
              <span>Total</span><span><?php echo $produto->preco; ?></span>
            </div>
            <div>
                <button class="btn btn-primary" onclick="addToCart('<?php echo $produto->cod; ?>', '<?php echo addslashes($produto->nome); ?>', '<?php echo $produto->preco; ?>', '<?php echo $produto->imagem; ?>')">Adicionar à Sacola</button>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>
</body>
</html>