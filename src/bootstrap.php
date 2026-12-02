<?php
// Carregado no início de todas as páginas de public/.
declare(strict_types=1);

date_default_timezone_set('America/Sao_Paulo');

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

require __DIR__ . '/config.php';
require __DIR__ . '/db.php';
require __DIR__ . '/helpers.php';
require __DIR__ . '/auth.php';
require __DIR__ . '/validacao.php';
require __DIR__ . '/progresso.php';
require __DIR__ . '/repositorios.php';
require __DIR__ . '/layout.php';
