<?php
session_start();
if(!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}
include('../includes/header.php');
?>
<div class="bg-white p-4 rounded shadow-sm">
  <h2>Painel Admin</h2>
  <div class="list-group">
    <a href="produtos.php" class="list-group-item list-group-item-action">Gerenciar Produtos</a>
    <a href="vendas.php" class="list-group-item list-group-item-action">Vendas</a>
    <a href="logs.php" class="list-group-item list-group-item-action">Logs</a>
    <a href="logout.php" class="list-group-item list-group-item-action text-danger">Sair</a>
  </div>
</div>
<?php include('../includes/footer.php'); ?>