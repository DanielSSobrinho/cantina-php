<?php
session_start();
include('includes/db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    $sql = "SELECT * FROM usuarios WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res && $res->num_rows === 1) {
        $u = $res->fetch_assoc();
        if (password_verify($senha, $u['senha_hash'])) {
            unset($u['senha_hash']);
            $_SESSION['usuario'] = $u;
            if ($u['tipo'] === 'admin') {
                header('Location: admin/index.php');
            } else {
                header('Location: encomendar.php');
            }
            exit;
        } else {
            $erro = 'Senha incorreta.';
        }
    } else {
        $erro = 'Usuário não encontrado.';
    }
}
include('includes/header.php');
?>

<div class="bg-white p-4 rounded shadow-sm" style="max-width:480px;margin:auto;">
  <h3>Login</h3>
  <?php if(isset($erro)) echo '<div class="alert alert-danger">'.htmlspecialchars($erro).'</div>'; ?>
  <form method="post">
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input class="form-control" type="email" name="email" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Senha</label>
      <input class="form-control" type="password" name="senha" required>
    </div>
    <button class="btn btn-primary">Entrar</button>
    <a href="register.php" class="btn btn-link">Cadastrar</a>
  </form>
</div>

<?php include('includes/footer.php'); ?>