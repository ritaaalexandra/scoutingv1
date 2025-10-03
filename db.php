<?php
// db.php
// Edita estas variáveis com as tuas credenciais antes de usar
$DB_HOST = 'localhost';
$DB_USER = 'teu_user';
$DB_PASS = 'tua_password';
$DB_NAME = 'sportscouting';


$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_errno) {
die("Falha na ligação à BD: (" . $conn->connect_errno . ") " . $conn->connect_error);
}
$conn->set_charset('utf8mb4');


// Pequena função para escapar output (XSS)
function e($str) {
return htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');