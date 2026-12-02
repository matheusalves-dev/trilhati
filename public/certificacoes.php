<?php
// Catálogo de certificações: consulta com filtros (US10) e gestão pelo administrador (US09)
require __DIR__ . '/../src/bootstrap.php';
$u = exigir_login();
$admin = eh_admin();

$filtro = [
    'q' => trim($_GET['q'] ?? ''),
    'area' => $_GET['area'] ?? '',
    'tipo' => $_GET['tipo'] ?? '',
];
$lista = listar_certificacoes($filtro);

cabecalho('Certificações', 'certificacoes');
?>
<div class="titulo-linha">
  <div>
    <h1>Catálogo de certificações</h1>
    <p class="sub"><?= count($lista) ?> certificação(ões)<?= $admin ? ' • você está como administrador' : '' ?></p>
  </div>
  <?php if ($admin): ?><a class="btn" href="certificacao_form.php">+ Nova certificação</a><?php endif; ?>
</div>

<form class="filtros" method="get">
  <input name="q" type="search" placeholder="Buscar por nome ou emissor..." value="<?= e($filtro['q']) ?>" aria-label="Buscar">
  <select name="area" aria-label="Área">
    <option value="">Área: todas</option>
    <?php foreach (AREAS as $k => $v): ?>
      <option value="<?= $k ?>" <?= $filtro['area'] === $k ? 'selected' : '' ?>><?= $v ?></option>
    <?php endforeach; ?>
  </select>
  <select name="tipo" aria-label="Gratuitas ou pagas">
    <option value="">Gratuitas e pagas</option>
    <option value="gratuita" <?= $filtro['tipo'] === 'gratuita' ? 'selected' : '' ?>>Só gratuitas</option>
    <option value="paga" <?= $filtro['tipo'] === 'paga' ? 'selected' : '' ?>>Só pagas</option>
  </select>
  <button class="btn sec">Filtrar</button>
  <?php if ($filtro['q'] || $filtro['area'] || $filtro['tipo']): ?><a class="link" href="certificacoes.php">Limpar</a><?php endif; ?>
</form>

<?php if (!$lista): ?>
  <div class="vazio"><p><strong>Nenhuma certificação encontrada.</strong></p><p>Tente outros filtros.</p></div>
<?php else: ?>
<div class="grade">
  <?php foreach ($lista as $c): ?>
  <article class="cartao trilha">
    <div class="tags">
      <span class="tag <?= $c['gratuita'] ? 'gratis' : 'paga' ?>"><?= $c['gratuita'] ? 'Gratuita' : 'Paga' ?></span>
      <span class="tag neutra"><?= AREAS[$c['area']] ?></span>
    </div>
    <h2><?= e($c['nome']) ?></h2>
    <p class="sub"><?= e($c['emissor']) ?>
      <?php if (!$c['gratuita']): ?>• <?= $c['custo'] !== null ? 'Custo: ' . moeda((float) $c['custo']) : 'Custo: consulte o site oficial' ?><?php endif; ?></p>
    <?php if ($c['link_oficial']): ?><p><a class="link" href="<?= e($c['link_oficial']) ?>" target="_blank" rel="noopener">Página oficial ↗</a></p><?php endif; ?>
    <div class="acoes">
      <a class="btn peq" href="trilha_form.php?certificacao_id=<?= (int) $c['id'] ?>">Criar trilha</a>
      <?php if ($admin): ?>
        <a class="btn sec peq" href="certificacao_form.php?id=<?= (int) $c['id'] ?>">Editar</a>
        <form method="post" action="certificacao_excluir.php" data-confirm="Excluir a certificação “<?= e($c['nome']) ?>” do catálogo?">
          <?= campo_csrf() ?><input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
          <button class="btn perigo peq">Excluir</button>
        </form>
      <?php endif; ?>
    </div>
  </article>
  <?php endforeach; ?>
</div>
<?php endif; ?>
<?php rodape();
