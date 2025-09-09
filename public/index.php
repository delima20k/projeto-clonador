<?php ?>
<!doctype html><html lang="pt-br"><head><meta charset="utf-8">
<title>mecro precell — Clonar Página & Criar AIDA</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="assets/css/style.css">
<script src="assets/js/app.js" defer></script>
</head><body>
<header class="container">
  <h1>micro <span>precell</span></h1>
  <p class="helper">Clonador de páginas (com permissão) + criativos AIDA.</p>
  <div class="notice">⚠️ Use apenas com páginas que você possui ou tem autorização para clonar.</div>
</header>
<main class="container">
  <a class="btn" href="cadastro.php" style="margin-bottom:20px;display:inline-block">Cadastrar novo usuário</a>
  <form class="card" method="post" action="process.php">
    <h2>Configurações</h2>
    <label>URL da página a clonar</label>
    <input id="src_url" name="src_url" type="url" placeholder="https://exemplo.com/venda.html" required>

    <div class="row">
      <div><label>URL/Link de afiliado (CTA)</label>
        <input name="affiliate_url" type="url" placeholder="https://seuafiliado.com/oferta"></div>
      <div><label>WhatsApp (opcional, ex 5531999999999)</label>
        <input name="whatsapp" type="text" placeholder="5531999999999"></div>
    </div>

    <label>Pixel (opcional, cole o snippet &lt;script&gt;...)</label>
    <textarea name="pixel" placeholder="&lt;script&gt;...&lt;/script&gt;"></textarea>

    <div class="row">
      <div><label>Nome do produto</label>
        <input id="product_name" name="product_name" required placeholder="Nome do Produto"></div>
      <div><label>O que o cliente vai receber</label>
        <input name="receive_text" required placeholder="Ex.: curso completo + suporte"></div>
    </div>

    <label>Pasta de saída (slug)</label>
    <input id="slug" name="slug" placeholder="auto com base na URL">

    <button class="btn primary" type="submit">Gerar página clonada + 3 AIDA</button>
    <p class="helper">Saída em <small class="code">public/output/&lt;slug&gt;/</small></p>
  </form>
</main>
<footer class="container footer">© mecro precell</footer>
</body></html>
