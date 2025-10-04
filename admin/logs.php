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
  <h3>Logs</h3>
  <table class="table">
    <thead><tr><th>ID</th><th>Ação</th><th>Admin</th><th>Data</th></tr></thead>
    <tbody>
    <?php
    $res = $conn->query("SELECT * FROM logs ORDER BY data_hora DESC");
    while($r = $res->fetch_assoc()){
      echo '<tr><td>'.$r['id'].'</td><td>'.htmlspecialchars($r['acao']).'</td><td>'.$r['usuario_admin'].'</td><td>'.$r['data_hora'].'</td></tr>';
    }
    ?>
    </tbody>
  </table>
</div>
<?php include('../includes/footer.php'); ?>