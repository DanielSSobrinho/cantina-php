<?php
// Script para popular banco com admin e produtos de exemplo.
// Execute uma vez após configurar includes/db.php
include('includes/db.php');

// Cria admin se não existir
$admin_email = 'admin@cantina';
$admin_pass = 'Bigode@2025';
$check = $conn->prepare("SELECT id FROM usuarios WHERE email=?");
$check->bind_param('s', $admin_email);
$check->execute();
$check->store_result();
if ($check->num_rows === 0) {
    $hash = password_hash($admin_pass, PASSWORD_DEFAULT);
    $ins = $conn->prepare("INSERT INTO usuarios (nome, telefone, email, senha_hash, tipo) VALUES (?,?,?,?, 'admin')");
    $nome = 'Administrador';
    $telefone = '';
    $ins->bind_param('ssss', $nome, $telefone, $admin_email, $hash);
    $ins->execute();
}

// Produtos exemplo
$produtos = [
    ['Pastel', 'Pastel de carne tradicional', 5.50, 'Sexta-feira', 'pastel.jpg'],
    ['Lanche de Linguiça', 'Pão com linguiça toscana', 12.00, 'Sábado', 'linguica.jpg'],
    ['Caldo', 'Caldo quente especial', 8.00, 'Domingo', 'caldo.jpg'],
];

foreach ($produtos as $p) {
    $stmt = $conn->prepare("SELECT id FROM produtos WHERE nome=?");
    $stmt->bind_param('s', $p[0]);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows === 0) {
        $i = $conn->prepare("INSERT INTO produtos (nome, descricao, preco, disponibilidade_dia, imagem) VALUES (?,?,?,?,?)");
        $i->bind_param('ssdss', $p[0], $p[1], $p[2], $p[3], $p[4]);
        $i->execute();
    }
}

echo 'Seed executado. Admin criado: admin@cantina (senha: Bigode@2025) e produtos adicionados.';
?>