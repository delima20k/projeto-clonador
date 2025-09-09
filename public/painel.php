<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}
$nome = $_SESSION['usuario']['nome'];
?>
<!doctype html><html lang="pt-br"><head><meta charset="utf-8">
<title>Painel - mecro precell</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="assets/css/style.css">
</head><body>
<main class="container">
  <div class="card">
    <h2>Bem-vindo, <?=htmlspecialchars($nome)?>!</h2>
    <p>Seu cadastro foi confirmado e você está logado.</p>
    <a href="logout.php">Sair</a>
  </div>
</main>
</body></html>
