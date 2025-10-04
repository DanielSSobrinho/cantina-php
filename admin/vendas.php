<?php
session_start();
if(!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}
include('../includes/db.php');
include('../includes/header.php');
?>
<div class="bg-white p-4 rounded shadow-sm">
  <h3>Vendas</h3>
  <table class="table">
    <thead><tr><th>ID</th><th>Usuário</th><th>Produto</th><th>Qtd</th><th>Total</th><th>Data</th></tr></thead>
    <tbody>
    <?php
    $sql = "SELECT v.*, u.nome as cliente, p.nome as produto FROM vendas v LEFT JOIN usuarios u ON v.usuario_id=u.id LEFT JOIN produtos p ON v.produto_id=p.id ORDER BY v.data_venda DESC";
    $res = $conn->query($sql);
    while($r = $res->fetch_assoc()){
      echo '<tr>
              <td>'.$r['id'].'</td>
              <td>'.htmlspecialchars($r['cliente']).'</td>
              <td>'.htmlspecialchars($r['produto']).'</td>
              <td>'.$r['quantidade'].'</td>
              <td>R$ '.number_format($r['total'],2,',','').'</td>
              <td>'.$r['data_venda'].'</td>
            </tr>';
    }
    ?>
    </tbody>
  </table>
</div>
<?php include('../includes/footer.php'); ?>