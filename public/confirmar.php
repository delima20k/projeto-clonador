<?php
// Confirmação do cadastro via token
session_start();
require __DIR__.'/../src/utils.php';
$token = $_GET['token'] ?? '';
if (!$token) exitWithError('Token inválido.');
$usuarios = file_exists(__DIR__.'/../src/usuarios.sql') ? json_decode(file_get_contents(__DIR__.'/../src/usuarios.sql'), true) : [];
$encontrado = false;
foreach ($usuarios as &$u) {
    if ($u['token'] === $token && !$u['ativo']) {
        $u['ativo'] = true;
        $_SESSION['usuario'] = [ 'nome' => $u['nome'], 'email' => $u['email'] ];
        $encontrado = true;
        break;
    }
}
if ($encontrado) {
    file_put_contents(__DIR__.'/../src/usuarios.sql', json_encode($usuarios));
    header('Location: painel.php');
    exit;
}
exitWithError('Token inválido ou já confirmado.');
