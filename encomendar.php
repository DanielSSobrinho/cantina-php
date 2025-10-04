<?php
session_start();
include('includes/db.php');
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
$user = $_SESSION['usuario'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $produto_id = intval($_POST['produto_id']);
    $quant = max(1, intval($_POST['quant']));
    // fetch price
    $sql = "SELECT preco FROM produtos WHERE id = ?";
    $s = $conn->prepare($sql);
    $s->bind_param('i', $produto_id);
    $s->execute();
    $r = $s->get_result()->fetch_assoc();
    $total = $r ? $r['preco'] * $quant : 0;
    $ins = "INSERT INTO vendas (usuario_id, produto_id, quantidade, total) VALUES (?,?,?,?)";
    $t = $conn->prepare($ins);
    $t->bind_param('iiid', $user['id'], $produto_id, $quant, $total);
    if ($t->execute()) {
        header('Location: encomendar.php?ok=1');
        exit;
    } else {
        $erro = 'Erro ao registrar pedido.';
    }
}

include('includes/header.php');
?>

<div class="bg-white p-4 rounded shadow-sm">
  <h3>Encomendar</h3>
  <?php if(isset($_GET['ok'])) echo '<div class="alert alert-success">Pedido registrado com sucesso!</div>'; ?>
  <div class="row">
    <?php
    $sql = "SELECT * FROM produtos";
    $res = $conn->query($sql);
    while($p = $res->fetch_assoc()) {
      echo '<div class="col-md-4 mb-3">
              <div class="card h-100">
                <img src="assets/img/'.htmlspecialchars($p['imagem']).'" class="card-img-top" alt="'.htmlspecialchars($p['nome']).'">
                <div class="card-body">
                  <h5>'.htmlspecialchars($p['nome']).'</h5>
                  <p>'.htmlspecialchars($p['descricao']).'</p>
                  <p><strong>R$ '.number_format($p['preco'],2,',','').'</strong></p>
                  <form method="post" class="d-flex gap-2">
                    <input type="hidden" name="produto_id" value="'.intval($p['id']).'">
                    <input type="number" name="quant" value="1" min="1" class="form-control" style="width:80px">
                    <button class="btn btn-primary">Encomendar</button>
                  </form>
                </div>
              </div>
            </div>';
    }
    ?>
  </div>
</div>

<?php include('includes/footer.php'); ?>