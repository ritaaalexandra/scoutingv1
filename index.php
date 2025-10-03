<?php


$loggedIn = isset($_SESSION['user_id']);
$tipo = $loggedIn ? $_SESSION['tipo'] : null;
?>
<!doctype html>
<html lang="pt">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SportScouting — Recrutamento</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
<div class="leftbox">
<?php if (!$loggedIn): ?>
<div class="anon-box">
<h3>Anónimo</h3>
<p>Efetuar registo no sistema. Aceder a informações básicas.</p>
<form action="login.php" method="post" class="login-compact">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Entrar</button>
</form>
<a class="btn-outline" href="register.php">Registe‑se</a>
</div>
<?php else: ?>
<div class="user-box">
<p>Olá, <strong><?php echo e($_SESSION['nome'] ?? 'Utilizador'); ?></strong></p>
<p>Perfil: <?php echo e($_SESSION['tipo']); ?></p>
<a href="painel/<?php echo strtolower($_SESSION['tipo']); ?>.php">Ir para o painel</a> |
<a href="logout.php">Sair</a>
</div>
<?php endif; ?>
</div>


<div class="brand">
<h1>SportScouting</h1>
<p>Plataforma de recrutamento — Futurista & futebolística</p>
</div>
</header>


<main class="hero">
<section class="players-grid">
<!-- EXEMPLO: substitui as imagens por fotos reais na pasta images/ -->
<article class="player-card">
<img src="https://via.placeholder.com/900x500?text=Jogador+1" alt="Jogador 1">
<div class="player-info">
<h2>Cristiano Ronaldo</h2>
<p>Breve biografia: Campeonato, golos, trajectória — um resumo histórico e características do jogador.</p>
</div>
</article>


<article class="player-card">
<img src="https://via.placeholder.com/900x500?text=Jogador+2" alt="Jogador 2">
<div class="player-info">
<h2>Lionel Messi</h2>
<p>Breve biografia: Principais conquistas, estilo de jogo e evolução.</p>
</div>
</article>


<article class="player-card">
<img src="https://via.placeholder.com/900x500?text=Jogador+3" alt="Jogador 3">
<div class="player-info">
<h2>Kylian Mbappé</h2>
<p>Breve biografia: Velocidade, finalização e potencial actual.</p>
</div>
</article>


</section>


<section class="contacts">
<h3>Contactos</h3>
<p>Email: contacto@sportscouting.pt</p>
<p>Instagram / Twitter / Tel: (opcional)</p>
</section>
</main>


<script src="js/app.js"></script>
</body>
</html>