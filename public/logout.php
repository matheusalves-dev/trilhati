<?php
require __DIR__ . '/../src/bootstrap.php';
exigir_post_com_csrf();

$_SESSION = [];
session_destroy();
session_start();
flash('sucesso', 'Você saiu do sistema.');
redirecionar('index.php');
