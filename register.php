<?php
session_start();
include('includes/db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    $hash = password_hash($senha, PASSWORD_DEFAULT);
    $sql = "INSERT INTO usuarios (nome, telefone, email, senha_hash, tipo) VALUES (?,?,?,?, 'cliente')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssss', $nome, $telefone, $email, $hash);
    if ($stmt->execute()) {
        header('Location: login.php');
        exit;
    } else {
        $erro = 'Erro ao cadastrar: ' . $conn->error;
    }
}
include('includes/header.php');
?>
<div class="bg-white p-4 rounded shadow-sm" style="max-width:600px;margin:auto;">
  <h3>Cadastro</h3>
  <?php if(isset($erro)) echo '<div class="alert alert-danger">'.htmlspecialchars($erro).'</div>'; ?>
  <form method="post">
    <div class="mb-3"><label class="form-label">Nome</label><input class="form-control" name="nome" required></div>
    <div class="mb-3"><label class="form-label">Telefone</label><input class="form-control" name="telefone"></div>
    <div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div>
    <div class="mb-3"><label class="form-label">Senha</label><input class="form-control" type="password" name="senha" required></div>
    <button class="btn btn-success">Cadastrar</button>
  </form>
</div>
<?php include('includes/footer.php'); ?>