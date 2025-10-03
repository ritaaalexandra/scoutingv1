<?php
require_once 'db.php';


$admin_email = 'admin@gmail.com';
$admin_pass = 'rita123!'; // muda antes de correr
$admin_name = 'Admin';


// verifica se já existe
$stmt = $conn->prepare("SELECT id FROM utilizadores WHERE email = ?");
$stmt->bind_param('s', $admin_email);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows > 0) {
echo "Admin já existe.\n";
exit;
}


$hash = password_hash($admin_pass, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO utilizadores (nome, email, password, tipo) VALUES (?, ?, ?, 'Admin')");
$stmt->bind_param('sss', $admin_name, $admin_email, $hash);
if ($stmt->execute()) {
echo "Admin criado com sucesso. Muda a password depois no painel.\n";
} else {
echo "Erro ao criar admin: " . $stmt->error;
}