<?php
// Página de espera após cadastro
session_start();
$email = $_SESSION['aguardando_confirmacao'] ?? null;
?>
<!doctype html><html lang="pt-br"><head><meta charset="utf-8">
<title>Aguardando Confirmação</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="assets/css/style.css">
</head><body>
<main class="container">
  <div class="card">
    <h2>Verifique seu e-mail</h2>
    <p>Enviamos um link de confirmação para <strong><?=htmlspecialchars($email)?></strong>.</p>
    <p>Após confirmar, você será redirecionado automaticamente.</p>
  </div>
  <a href="index.php">Voltar</a>
</main>
</body></html>
