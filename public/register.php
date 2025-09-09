<?php
// Registro do usuário, gera token de confirmação e envia e-mail
session_start();
require __DIR__.'/../src/utils.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    if (!$nome || !$email || !$senha) {
        exitWithError('Preencha todos os campos.');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        exitWithError('E-mail inválido.');
    }
    $hash = password_hash($senha, PASSWORD_DEFAULT);
    $token = bin2hex(random_bytes(16));
    $usuarios = file_exists(__DIR__.'/../src/usuarios.sql') ? json_decode(file_get_contents(__DIR__.'/../src/usuarios.sql'), true) : [];
    foreach ($usuarios as $u) {
        if ($u['email'] === $email) {
            exitWithError('E-mail já cadastrado.');
        }
    }
    $usuarios[] = [
        'nome' => $nome,
        'email' => $email,
        'senha' => $hash,
        'token' => $token,
        'ativo' => false
    ];
    file_put_contents(__DIR__.'/../src/usuarios.sql', json_encode($usuarios));
    // Envia e-mail de confirmação
    $link = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']) . '/confirmar.php?token=' . $token;
    $assunto = 'Confirme seu cadastro';
    $mensagem = "Olá $nome,\nClique para confirmar seu cadastro: $link";
    mail($email, $assunto, $mensagem); // Envio de e-mail de confirmação
    $_SESSION['aguardando_confirmacao'] = $email;
    header('Location: aguarde_confirmacao.php');
    exit;
}
exitWithError('Método inválido.');
