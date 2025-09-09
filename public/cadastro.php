<?php
session_start();
// Página de cadastro de usuário
// Simples: nome, email, senha
?>
<!doctype html><html lang="pt-br"><head><meta charset="utf-8">
<title>Cadastro - mecro precell</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="assets/css/style.css">
</head><body>
<div style="position:fixed;top:20px;left:20px;z-index:999;width:340px;">
  <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">
    <?php if (isset($_SESSION['usuario'])): ?>
      <img src="https://ui-avatars.com/api/?name=<?=urlencode($_SESSION['usuario']['nome'])?>&background=0b1220&color=fff&size=40" alt="avatar" style="width:40px;height:40px;border-radius:50%;border:2px solid #3b82f6;">
      <div style="flex:1;">
        <span style="font-size:15px;font-weight:600;">Olá, <?=htmlspecialchars($_SESSION['usuario']['nome'])?></span><br>
        <a href="logout.php" class="btn" style="margin-top:5px;">Deslogar</a>
      </div>
    <?php else: ?>
      <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" alt="login" style="width:40px;height:40px;border-radius:50%;opacity:0.7;">
      <div style="flex:1;">
        <span style="font-size:15px;font-weight:600;">Não logado</span>
      </div>
    <?php endif; ?>
  </div>
  <a href="#" onclick="alert('Funcionalidade Google OAuth precisa ser configurada!')" style="display:flex;align-items:center;gap:8px;background:#fff;border:1px solid #ccc;padding:8px 12px;border-radius:8px;text-decoration:none;font-weight:600;margin-bottom:12px;">
    <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/google/google-original.svg" alt="Google" style="width:22px;height:22px;">
    Cadastrar/Login com Google
  </a>
  <form class="card" method="post" action="register.php">
    <h2>Cadastro</h2>
    <label>Nome</label>
    <input name="nome" required>
    <label>Email</label>
    <input name="email" type="email" required>
    <label>Senha</label>
    <input name="senha" type="password" required>
    <button class="btn primary" type="submit">Cadastrar</button>
  </form>
  <a href="index.php">Voltar</a>
</div>
</body></html>
