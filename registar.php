<?php
// register.php
session_start();
require_once 'db.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$nome = trim($_POST['nome']);
$email = trim($_POST['email']);
$password = $_POST['password'];
$tipo = $_POST['tipo']; // Jogador, Diretor, Olheiro, Agente


// validações básicas
if (empty($nome) || empty($email) || empty($password)) {
$error = 'Preenche todos os campos.';
} else {
// verifica se já existe
$stmt = $conn->prepare("SELECT id FROM utilizadores WHERE email = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
$res = $stmt->