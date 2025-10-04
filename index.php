<?php include('includes/db.php'); ?>
<?php include('includes/header.php'); ?>

<div class="p-4 bg-white rounded shadow-sm">
  <h1>Bem-vindo à Cantina</h1>
  <p>Encomende os melhores lanches da nossa cantina. Abaixo encontram-se os lanches anunciados.</p>

  <h3 class="mt-4">Lanches anunciados</h3>
  <div class="row">
    <?php
    $sql = "SELECT * FROM produtos LIMIT 9";
    $res = $conn->query($sql);
    if ($res && $res->num_rows > 0) {
      while($row = $res->fetch_assoc()) {
        $img = !empty($row['imagem']) ? $row['imagem'] : 'placeholder.png';
        echo '<div class="col-md-4 mb-3">
                <div class="card h-100">
                  <img src="assets/img/'.$img.'" class="card-img-top" alt="'.$row['nome'].'">
                  <div class="card-body">
                    <h5 class="card-title">'.htmlspecialchars($row['nome']).'</h5>
                    <p class="card-text">'.htmlspecialchars($row['descricao']).'</p>
                    <p class="mb-1"><strong>Preço:</strong> R$ '.number_format($row['preco'],2,',','').'</p>
                    <p class="mb-0"><small>Disponível: '.$row['disponibilidade_dia'].'</small></p>
                  </div>
                </div>
              </div>';
      }
    } else {
      echo '<p>Nenhum produto cadastrado. Execute <code>seed.php</code> para popular o banco.</p>';
    }
    ?>
  </div>
</div>

<?php include('includes/footer.php'); ?>