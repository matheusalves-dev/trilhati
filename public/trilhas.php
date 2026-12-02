<?php
// Tela 2 — Minhas trilhas: listar, buscar e filtrar (US03), com progresso e prazo (US08)
require __DIR__ . '/../src/bootstrap.php';
$u = exigir_login();

$filtro = [
    'q' => trim($_GET['q'] ?? ''),
    'status' => $_GET['status'] ?? '',
    'area' => $_GET['area'] ?? '',
];
$trilhas = listar_trilhas($u['id'], $filtro);
$emRisco = count(array_filter($trilhas, fn($t) => in_array($t['resumo']['situacao'], ['em_risco', 'atrasada'], true)));

cabecalho('Minhas trilhas', 'trilhas');
?>
<div class="titulo-linha">
  <div>
    <h1>Minhas trilhas</h1>
    <p class="sub"><?= count($trilhas) ?> trilha(s) • <?= $emRisco ?> em risco ou atrasada(s)</p>
  </div>
  <a class="btn" href="trilha_form.php">+ Nova trilha</a>
</div>

<form class="filtros" method="get">
  <input name="q" type="search" placeholder="Buscar trilha ou certificação..." value="<?= e($filtro['q']) ?>" aria-label="Buscar">
  <select name="status" aria-label="Status">
    <option value="">Status: todos</option>
    <?php foreach (STATUS_TRILHA as $k => $v): ?>
      <option value="<?= $k ?>" <?= $filtro['status'] === $k ? 'selected' : '' ?>><?= $v ?></option>
    <?php endforeach; ?>
  </select>
  <select name="area" aria-label="Área">
    <option value="">Área: todas</option>
    <?php foreach (AREAS as $k => $v): ?>
      <option value="<?= $k ?>" <?= $filtro['area'] === $k ? 'selected' : '' ?>><?= $v ?></option>
    <?php endforeach; ?>
  </select>
  <button class="btn sec">Filtrar</button>
  <?php if ($filtro['q'] || $filtro['status'] || $filtro['area']): ?><a class="link" href="trilhas.php">Limpar</a><?php endif; ?>
</form>

<?php if (!$trilhas): ?>
  <div class="vazio">
    <p><strong>Nenhuma trilha encontrada.</strong></p>
    <p><?= ($filtro['q'] || $filtro['status'] || $filtro['area']) ? 'Tente mudar a busca ou os filtros.' : 'Crie sua primeira trilha ou escolha uma certificação no catálogo.' ?></p>
  </div>
<?php else: ?>
<div class="grade">
  <?php foreach ($trilhas as $t): $r = $t['resumo']; ?>
  <article class="cartao trilha">
    <div class="tags">
      <?php if ($t['cert_nome']): ?>
        <span class="tag <?= $t['cert_gratuita'] ? 'gratis' : 'paga' ?>"><?= $t['cert_gratuita'] ? 'Gratuita' : 'Paga' ?></span>
      <?php else: ?>
        <span class="tag neutra">Trilha livre</span>
      <?php endif; ?>
      <?= selo_situacao($r['situacao']) ?>
    </div>
    <h2><a href="trilha_ver.php?id=<?= (int) $t['id'] ?>"><?= e($t['titulo']) ?></a></h2>
    <p class="sub">Meta: <?= data_br($t['data_meta']) ?> • <?= $r['concluidas'] ?> de <?= $r['total'] ?> etapas</p>
    <div class="progresso">
      <div class="barra <?= $r['situacao'] ?>"><i style="width: <?= $r['percentual'] ?>%"></i></div>
      <strong><?= $r['percentual'] ?>%</strong>
    </div>
    <div class="acoes">
      <a class="btn sec peq" href="trilha_ver.php?id=<?= (int) $t['id'] ?>">Abrir</a>
      <a class="btn sec peq" href="trilha_form.php?id=<?= (int) $t['id'] ?>">Editar</a>
      <form method="post" action="trilha_excluir.php" data-confirm="Excluir a trilha “<?= e($t['titulo']) ?>” e todas as suas etapas? Essa ação não pode ser desfeita.">
        <?= campo_csrf() ?><input type="hidden" name="id" value="<?= (int) $t['id'] ?>">
        <button class="btn perigo peq">Excluir</button>
      </form>
    </div>
  </article>
  <?php endforeach; ?>
</div>
<?php endif; ?>
<?php rodape();
