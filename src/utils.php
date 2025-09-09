<?php
function exitWithError($msg){
  http_response_code(400);
  echo '<!doctype html><meta charset="utf-8"><link rel="stylesheet" href="assets/css/style.css">';
  echo '<div class="container"><div class="card"><h2>Erro</h2><p>'.htmlspecialchars($msg).'</p>';
  echo '<a class="btn ghost" href="index.php">Voltar</a></div></div>';
  exit;
}
function make_slug($s){
  $s = strtolower(iconv('UTF-8','ASCII//TRANSLIT',$s));
  $s = preg_replace('/https?:\/\//','',$s);
  $s = preg_replace('/^www\./','',$s);
  $s = preg_replace('/[^a-z0-9]+/','-',$s);
  $s = trim($s,'-');
  return substr($s,0,60);
}
function is_forbidden_host($url){
  $p = parse_url($url);
  if(!$p || empty($p['host'])) return true;
  $h = $p['host'];
  if($h==='localhost' || $h==='127.0.0.1') return true;
  $ip_prefixes = ['10.','192.168.','172.16.','172.17.','172.18.','172.19.','172.20.','172.21.','172.22.','172.23.','172.24.','172.25.','172.26.','172.27.','172.28.','172.29.','172.30.','172.31.'];
  foreach($ip_prefixes as $pre){ if(strpos($h,$pre)===0) return true; }
  return false;
}
function fetch_html($url){
  $ch = curl_init($url);
  curl_setopt_array($ch,[
    CURLOPT_RETURNTRANSFER=>true,
    CURLOPT_FOLLOWLOCATION=>true,
    CURLOPT_MAXREDIRS=>5,
    CURLOPT_TIMEOUT=>15,
    CURLOPT_USERAGENT=>'mecro-precell/1.0',
  ]);
  $resp = curl_exec($ch);
  $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
  curl_close($ch);
  if($resp===false || $code>=400) return [false,null];
  return [true,$resp];
}
function allow_basic_pixel($txt){
  $txt = preg_replace('/on[a-z]+\s*=\s*"[^"]*"/i','',$txt);
  $txt = preg_replace("/on[a-z]+\s*=\s*'[^']*'/i",'',$txt);
  if(preg_match('/<(script|img)\b/i',$txt)) return $txt;
  return '';
}
function build_cta_bar($affiliate,$whats){
  $wa='';
  if($whats){
    $wa_url='https://wa.me/'.preg_replace('/\D+/','',$whats);
    $wa='<a href="'.$wa_url.'" target="_blank" class="mp-btn" style="background:#22c55e">WhatsApp</a>';
  }
  $cta='';
  if($affiliate){
    $cta='<a href="'.htmlspecialchars($affiliate,ENT_QUOTES,'UTF-8').'" target="_blank" class="mp-btn">Comprar</a>';
  }
  $bar='<div class="mp-topbar" style="position:fixed;z-index:2147483647;top:0;left:0;right:0;display:flex;gap:8px;align-items:center;justify-content:center;background:#0b1220;color:#e6eef8;border-bottom:1px solid #1f2a3a;padding:10px;font-family:system-ui,sans-serif">
  <strong>mecro precell</strong>'.$cta.$wa.'</div>
  <style>.mp-btn{padding:8px 12px;border-radius:10px;background:#3b82f6;color:#fff;text-decoration:none;font-weight:700;border:1px solid rgba(255,255,255,.08)}</style>
  <script>document.addEventListener("DOMContentLoaded",function(){document.body.style.paddingTop="50px";});</script>';
  return $bar;
}
function build_aida($product,$receive,$affiliate){
  $product_h=htmlspecialchars($product,ENT_QUOTES,'UTF-8');
  $receive_h=htmlspecialchars($receive,ENT_QUOTES,'UTF-8');
  $cta=$affiliate?'<p><a href="'.htmlspecialchars($affiliate,ENT_QUOTES,'UTF-8').'" target="_blank">👉 Quero agora</a></p>':'';
  $tpl=function($title,$hook) use($product_h,$receive_h,$cta){
    return "<section class='card'><h2>$title</h2>
    <h3>Atenção</h3><p>$hook</p>
    <h3>Interesse</h3><p>Conheça o $product_h: pensado para quem busca resultado real e rápido.</p>
    <h3>Desejo</h3><p>Ao entrar, você recebe $receive_h — pronto para aplicar imediatamente.</p>
    <h3>Ação</h3>$cta</section>";
  };
  $v1=$tpl('Criativo 1','E se você resolvesse isso hoje mesmo?');
  $v2=$tpl('Criativo 2','Você está a um passo de destravar seu próximo nível.');
  $v3=$tpl('Criativo 3','Já imaginou conquistar em dias o que levaria meses?');
  return "<!doctype html><meta charset='utf-8'><link rel='stylesheet' href='../assets/css/style.css'><div class='container'><h1>Criativos AIDA — mecro precell</h1>$v1$v2$v3</div>";
}
