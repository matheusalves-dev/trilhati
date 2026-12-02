<?php
// Cabeçalho, menu e rodapé comuns a todas as páginas.
declare(strict_types=1);

function cabecalho(string $titulo, string $ativo = ''): void
{
    $u = usuario_logado();
    ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($titulo) ?> — TrilhaTI</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php if ($u): ?>
<header class="topo">
  <a class="logo" href="trilhas.php">Trilha<span>TI</span></a>
  <nav class="menu">
    <a href="trilhas.php" class="<?= $ativo === 'trilhas' ? 'on' : '' ?>">Minhas trilhas</a>
    <a href="certificacoes.php" class="<?= $ativo === 'certificacoes' ? 'on' : '' ?>">Certificações</a>
  </nav>
  <div class="usuario">
    <span class="nome"><?= e($u['nome']) ?><?= $u['perfil'] === 'admin' ? ' (admin)' : '' ?></span>
    <span class="avatar"><?= e(mb_strtoupper(mb_substr($u['nome'], 0, 1))) ?></span>
    <form method="post" action="logout.php"><?= campo_csrf() ?><button class="link-btn">Sair</button></form>
  </div>
</header>
<?php endif; ?>
<main class="<?= $u ? 'conteudo' : 'conteudo-login' ?>">
<?php foreach (pegar_flashes() as $f): ?>
  <div class="alerta <?= e($f['tipo']) ?>" role="status"><?= e($f['msg']) ?></div>
<?php endforeach; ?>
<?php
}

function rodape(): void
{
    ?>
</main>
<script src="assets/js/app.js"></script>
</body>
</html>
<?php
}

/** Mostra a mensagem de erro de um campo, se houver. */
function erro_campo(array $erros, string $campo): string
{
    return isset($erros[$campo]) ? '<p class="erro-campo">' . e($erros[$campo]) . '</p>' : '';
}

function classe_erro(array $erros, string $campo): string
{
    return isset($erros[$campo]) ? ' class="invalido"' : '';
}
