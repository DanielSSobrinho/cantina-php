<?php include('includes/db.php'); ?>
<?php include('includes/header.php'); ?>

<div class="bg-white p-4 rounded shadow-sm">
  <h2>Cardápio</h2>
  <div class="row">
<?php
$sql = "SELECT * FROM produtos";
$res = $conn->query($sql);
while($p = $res->fetch_assoc()) {
    $img = !empty($p['imagem']) ? $p['imagem'] : 'placeholder.png';
    ?>
    <div class="col-md-4 mb-3">
      <div class="card h-100">
        <img src="assets/img/<?php echo $img; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($p['nome']); ?>">
        <div class="card-body">
          <h5><?php echo htmlspecialchars($p['nome']); ?></h5>
          <p><?php echo htmlspecialchars($p['descricao']); ?></p>
          <p><strong>R$ <?php echo number_format($p['preco'],2,',',''); ?></strong></p>
          <p><small>Disponível: <?php echo $p['disponibilidade_dia']; ?></small></p>
        </div>
      </div>
    </div>
    <?php
}
?>
  </div>
</div>

<?php include('includes/footer.php'); ?>