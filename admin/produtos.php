<?php
session_start();
if(!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}
include('../includes/db.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao'])) {
    $acao = $_POST['acao'];
    if ($acao === 'add') {
        $nome = $_POST['nome']; $desc = $_POST['desc']; $preco = $_POST['preco']; $dia = $_POST['dia']; $img = $_POST['img'];
        $sql = "INSERT INTO produtos (nome, descricao, preco, disponibilidade_dia, imagem) VALUES (?,?,?,?,?)";
        $s = $conn->prepare($sql);
        $s->bind_param('ssdss', $nome, $desc, $preco, $dia, $img);
        $s->execute();
    } elseif ($acao === 'del') {
        $id = intval($_POST['id']);
        $conn->query("DELETE FROM produtos WHERE id=$id");
    }
}
include('../includes/header.php');
?>
<div class="bg-white p-4 rounded shadow-sm">
  <h3>Produtos</h3>
  <form method="post" class="row g-2 mb-3">
    <input type="hidden" name="acao" value="add">
    <div class="col-md-3"><input class="form-control" name="nome" placeholder="Nome" required></div>
    <div class="col-md-3"><input class="form-control" name="desc" placeholder="Descrição"></div>
    <div class="col-md-1"><input class="form-control" name="preco" placeholder="Preço" required></div>
    <div class="col-md-2"><input class="form-control" name="dia" placeholder="Disponibilidade"></div>
    <div class="col-md-2"><input class="form-control" name="img" placeholder="imagem.jpg"></div>
    <div class="col-md-1"><button class="btn btn-success">Adicionar</button></div>
  </form>

  <table class="table table-striped">
    <thead><tr><th>ID</th><th>Nome</th><th>Preço</th><th>Dia</th><th>Ações</th></tr></thead>
    <tbody>
      <?php
      $res = $conn->query("SELECT * FROM produtos");
      while($r = $res->fetch_assoc()) {
        echo '<tr>
                <td>'.$r['id'].'</td>
                <td>'.htmlspecialchars($r['nome']).'</td>
                <td>R$ '.number_format($r['preco'],2,',','').'</td>
                <td>'.$r['disponibilidade_dia'].'</td>
                <td>
                  <form method="post" style="display:inline">
                    <input type="hidden" name="acao" value="del">
                    <input type="hidden" name="id" value="'.$r['id'].'">
                    <button class="btn btn-sm btn-danger">Remover</button>
                  </form>
                </td>
              </tr>';
      }
      ?>
    </tbody>
  </table>
</div>
<?php include('../includes/footer.php'); ?>