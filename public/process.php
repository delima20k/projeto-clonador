
<?php
require __DIR__.'/../src/utils.php';
$config = require __DIR__.'/../src/config.php';

function db() {
  static $pdo = null;
  if ($pdo) return $pdo;
  $c = require __DIR__.'/../src/config.php';
  $dsn = "mysql:host={$c['host']};dbname={$c['dbname']};charset=utf8mb4";
  $pdo = new PDO($dsn, $c['user'], $c['pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
  return $pdo;
}

// Cadastro de usuário
if (isset($_POST['action']) && $_POST['action'] === 'register') {
  $nome = trim($_POST['nome'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $senha = $_POST['password'] ?? '';
  $senha2 = $_POST['password2'] ?? '';
  if (!$nome || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($senha) < 4) {
    exitWithError('Preencha todos os campos corretamente.');
  }
  if ($senha !== $senha2) {
    exitWithError('As senhas não coincidem.');
  }
  $pdo = db();
  $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = ?');
  $stmt->execute([$email]);
  if ($stmt->fetch()) {
    exitWithError('E-mail já cadastrado.');
  }
  $hash = password_hash($senha, PASSWORD_DEFAULT);
  $token = bin2hex(random_bytes(32));
  // Adiciona campo nome se existir na tabela
  try {
    $stmt = $pdo->prepare('INSERT INTO usuarios (email, senha, token_confirmacao, nome) VALUES (?, ?, ?, ?)');
    $stmt->execute([$email, $hash, $token, $nome]);
  } catch (PDOException $e) {
    // fallback para caso não exista o campo nome
    $stmt = $pdo->prepare('INSERT INTO usuarios (email, senha, token_confirmacao) VALUES (?, ?, ?)');
    $stmt->execute([$email, $hash, $token]);
  }

  // Enviar e-mail de confirmação
  $confirm_link = (isset($_SERVER['HTTPS']) ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']) . "/process.php?confirm=$token";
  $to = $email;
  $subject = 'Confirme seu cadastro - mecro precell';
  $message = "<h2>Confirmação de cadastro</h2><p>Para ativar sua conta, clique no link abaixo:</p><p><a href='$confirm_link'>$confirm_link</a></p>";
  $headers = "MIME-Version: 1.0\r\nContent-type: text/html; charset=UTF-8\r\nFrom: Suporte mecro precell <delima20k@gmail.com>";
  mail($to, $subject, $message, $headers);

  echo '<!doctype html><meta charset="utf-8"><link rel="stylesheet" href="assets/css/style.css"><div class="container card"><h2>Cadastro realizado!</h2><p>Verifique seu e-mail para confirmar o cadastro.</p><a class="btn ghost" href="index.php">Voltar</a></div>';
  exit;
}

// Recuperação de senha
if (isset($_POST['action']) && $_POST['action'] === 'recuperar') {
  $email = trim($_POST['email'] ?? '');
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exitWithError('E-mail inválido.');
  }
  $pdo = db();
  $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = ?');
  $stmt->execute([$email]);
  $user = $stmt->fetch();
  if (!$user) {
    exitWithError('E-mail não encontrado.');
  }
  $token = bin2hex(random_bytes(32));
  $stmt = $pdo->prepare('UPDATE usuarios SET token_confirmacao=? WHERE email=?');
  $stmt->execute([$token, $email]);
  $reset_link = (isset($_SERVER['HTTPS']) ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']) . "/process.php?reset=$token";
  $to = $email;
  $subject = 'Recuperação de senha - mecro precell';
  $message = "<h2>Recuperação de senha</h2><p>Para redefinir sua senha, clique no link abaixo:</p><p><a href='$reset_link'>$reset_link</a></p>";
  $headers = "MIME-Version: 1.0\r\nContent-type: text/html; charset=UTF-8\r\nFrom: Suporte mecro precell <delima20k@gmail.com>";
  mail($to, $subject, $message, $headers);
  echo '<!doctype html><meta charset="utf-8"><link rel="stylesheet" href="assets/css/style.css"><div class="container card"><h2>Verifique seu e-mail</h2><p>Enviamos um link para redefinir sua senha.</p><a class="btn ghost" href="index.php">Voltar</a></div>';
  exit;
}

// Redefinir senha via link
if (isset($_GET['reset'])) {
  $token = $_GET['reset'];
  echo '<!doctype html><meta charset="utf-8"><link rel="stylesheet" href="assets/css/style.css"><div class="container card"><h2>Redefinir senha</h2>';
  echo '<form method="post" action="process.php"><input type="hidden" name="action" value="reset"><input type="hidden" name="token" value="'.htmlspecialchars($token).'">';
  echo '<input name="password" type="password" placeholder="Nova senha" required><input name="password2" type="password" placeholder="Confirme a nova senha" required><button class="btn primary" type="submit">Salvar nova senha</button></form>';
  echo '</div>';
  exit;
}

// Salvar nova senha
if (isset($_POST['action']) && $_POST['action'] === 'reset') {
  $token = $_POST['token'] ?? '';
  $senha = $_POST['password'] ?? '';
  $senha2 = $_POST['password2'] ?? '';
  if (!$token || strlen($senha) < 4 || $senha !== $senha2) {
    exitWithError('Preencha corretamente.');
  }
  $pdo = db();
  $hash = password_hash($senha, PASSWORD_DEFAULT);
  $stmt = $pdo->prepare('UPDATE usuarios SET senha=?, token_confirmacao=NULL WHERE token_confirmacao=?');
  $stmt->execute([$hash, $token]);
  if ($stmt->rowCount()) {
    echo '<!doctype html><meta charset="utf-8"><link rel="stylesheet" href="assets/css/style.css"><div class="container card"><h2>Senha redefinida!</h2><p>Agora você pode fazer login.</p><a class="btn primary" href="index.php">Login</a></div>';
  } else {
    exitWithError('Token inválido ou expirado.');
  }
  exit;
}

// Confirmação de e-mail
if (isset($_GET['confirm'])) {
  $token = $_GET['confirm'];
  $pdo = db();
  $stmt = $pdo->prepare('UPDATE usuarios SET confirmado=1, token_confirmacao=NULL WHERE token_confirmacao=?');
  $stmt->execute([$token]);
  if ($stmt->rowCount()) {
    echo '<!doctype html><meta charset="utf-8"><link rel="stylesheet" href="assets/css/style.css"><div class="container card"><h2>E-mail confirmado!</h2><p>Agora você pode fazer login.</p><a class="btn primary" href="index.php">Login</a></div>';
  } else {
    exitWithError('Token inválido ou já confirmado.');
  }
  exit;
}

// Login
if (isset($_POST['action']) && $_POST['action'] === 'login') {
  $email = trim($_POST['email'] ?? '');
  $senha = $_POST['password'] ?? '';
  $pdo = db();
  $stmt = $pdo->prepare('SELECT id, senha, confirmado FROM usuarios WHERE email = ?');
  $stmt->execute([$email]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);
  if (!$user || !password_verify($senha, $user['senha'])) {
    exitWithError('E-mail ou senha incorretos.');
  }
  if (!$user['confirmado']) {
    exitWithError('Confirme seu e-mail antes de fazer login.');
  }
  session_start();
  $_SESSION['user_id'] = $user['id'];
  header('Location: painel.php');
  exit;
}

// ... Fluxo original do sistema (clonagem de página) ...
$src_url = trim($_POST['src_url'] ?? '');
$affiliate = trim($_POST['affiliate_url'] ?? '');
$whats = preg_replace('/\D+/', '', $_POST['whatsapp'] ?? '');
$pixel = $_POST['pixel'] ?? '';
$product = trim($_POST['product_name'] ?? '');
$receive = trim($_POST['receive_text'] ?? '');
$slug = trim($_POST['slug'] ?? '');

if(!filter_var($src_url, FILTER_VALIDATE_URL)){ exitWithError('URL inválida'); }
if($affiliate && !filter_var($affiliate, FILTER_VALIDATE_URL)){ exitWithError('URL de afiliado inválida'); }
if(!$slug){ $slug = make_slug($src_url ?: $product); }
if(!preg_match('/^[a-z0-9-]{3,60}$/', $slug)){ exitWithError('Slug inválido (letras, números e hífen)'); }
if(is_forbidden_host($src_url)){ exitWithError('Host não permitido.'); }

list($ok, $html) = fetch_html($src_url);
if(!$ok){ exitWithError('Falha ao buscar a página.'); }

if($pixel){
  $safe = allow_basic_pixel($pixel);
  $html = preg_replace('</head>i', $safe."\n</head>", $html, 1) ?: ($safe.$html);
}

$cta = build_cta_bar($affiliate, $whats);
$html = preg_replace('<body[^>]*>i', '$0' . "\n" . $cta, $html, 1) ?: ($cta . $html);

$base = htmlspecialchars($src_url, ENT_QUOTES, 'UTF-8');
$base_tag = '<base href="' . $base . '">';
if(stripos($html, '<base ') === false){
  $html = preg_replace('</head>i', $base_tag . "\n" . '</head>', $html, 1) ?: ($base_tag . $html);
}

$out_dir = __DIR__ . '/output/' . $slug;
if(!is_dir($out_dir)) mkdir($out_dir, 0775, true);
file_put_contents($out_dir . '/index.html', $html);
$creatives = build_aida($product, $receive, $affiliate);
file_put_contents($out_dir . '/creatives.html', $creatives);

$base_url = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
$public_path = $base_url . '/output/' . $slug . '/';
?>
<!doctype html><html lang="pt-br"><head><meta charset="utf-8"><title>Gerado</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="container">
<h1>✅ Gerado com sucesso</h1>
<div class="card">
  <p>Pasta: <strong><?=htmlspecialchars($slug)?></strong></p>
  <p><a class="link" href="<?= $public_path ?>index.html" target="_blank">Abrir página clonada</a></p>
  <p><a class="link" href="<?= $public_path ?>creatives.html" target="_blank">Abrir criativos AIDA</a></p>
</div>
<a class="btn ghost" href="index.php">Voltar</a>
</body></html>
