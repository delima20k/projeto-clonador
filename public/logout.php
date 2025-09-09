<?php
// Logout: encerra a sessão e volta para o início
session_start();
session_destroy();
header('Location: index.php');
exit;
