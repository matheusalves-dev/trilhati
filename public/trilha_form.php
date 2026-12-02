<?php
// Tela 3 — Nova trilha (US02) e editar trilha (US04)
require __DIR__ . '/../src/bootstrap.php';
$u = exigir_login();

$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
$original = null;
if ($id) {
    $original = buscar_trilha($id, $u['id']);
    if (!$original) {
        flash('erro', 'Trilha não encontrada.');
        redirecionar('trilhas.php');
    }
}

$d = $original ?? [
    'titulo' => '',
    'certificacao_id' => $_GET['certificacao_id'] ?? '',
    'objetivo' => '',
    'data_inicio' => hoje(),
    'data_meta' => '',
    'status' => 'ativa',
];
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigir_post_com_csrf();
    $d = array_merge($d, array_map(fn($v) => is_string($v) ? trim($v) : $v, $_POST));
    $erros = validar_trilha($d, $original);
    if (!$erros) {
        $novoId = salvar_trilha($d, $u['id'], $id);
        if ($id) {
            flash('sucesso', 'Trilha atualizada.');
            redirecionar('trilha_ver.php?id=' . $novoId);
        }
        flash('sucesso', 'Trilha criada! Agora adicione as etapas de estudo.');
        redirecionar('trilha_ver.php?id=' . $novoId);
    }
}

// Se veio do catálogo, preenche o título com o nome da certificação.
if (!$id && $_SERVER['REQUEST_METHOD'] !== 'POST' && $d['certificacao_id'] !== '' && $c = buscar_certificacao((int) $d['certificacao_id'])) {
    $d['titulo'] = 'Preparação ' . $c['nome'];
}

$certificacoes = listar_certificacoes();
cabecalho($id ? 'Editar trilha' : 'Nova trilha', 'trilhas');
?>
<div class="cartao medio">
  <p class="trilha-nav"><a href="trilhas.php">Minhas trilhas</a> › <?= $id ? 'Editar trilha' : 'Nova trilha' ?></p>
  <h1><?= $id ? 'Editar trilha' : 'Nova trilha de estudo' ?></h1>
  <form method="post" novalidate>
    <?= campo_csrf() ?>
    <label for="titulo">Título da trilha *</label>
    <input id="titulo" name="titulo" maxlength="120" value="<?= e($d['titulo']) ?>" required<?= classe_erro($erros, 'titulo') ?>>
    <?= erro_campo($erros, 'titulo') ?>

    <label for="certificacao_id">Certificação-alvo</label>
    <select id="certificacao_id" name="certificacao_id"<?= classe_erro($erros, 'certificacao_id') ?>>
      <option value="">Nenhuma (trilha livre)</option>
      <?php foreach ($certificacoes as $c): ?>
        <option value="<?= (int) $c['id'] ?>" <?= (string) $d['certificacao_id'] === (string) $c['id'] ? 'selected' : '' ?>>
          <?= e($c['nome']) ?> (<?= e($c['emissor']) ?>) — <?= $c['gratuita'] ? 'Gratuita' : 'Paga' ?>
        </option>
      <?php endforeach; ?>
    </select>
    <?= erro_campo($erros, 'certificacao_id') ?>

    <label for="objetivo">Objetivo</label>
    <textarea id="objetivo" name="objetivo" maxlength="255" rows="3"<?= classe_erro($erros, 'objetivo') ?>><?= e($d['objetivo']) ?></textarea>
    <?= erro_campo($erros, 'objetivo') ?>

    <div class="duas-colunas">
      <div>
        <label for="data_inicio">Data de início *</label>
        <input id="data_inicio" name="data_inicio" type="date" value="<?= e($d['data_inicio']) ?>" required<?= classe_erro($erros, 'data_inicio') ?>>
        <?= erro_campo($erros, 'data_inicio') ?>
      </div>
      <div>
        <label for="data_meta">Data-meta *</label>
        <input id="data_meta" name="data_meta" type="date" value="<?= e($d['data_meta']) ?>" required<?= classe_erro($erros, 'data_meta') ?>>
        <?= erro_campo($erros, 'data_meta') ?>
      </div>
    </div>

    <?php if ($id): ?>
      <label for="status">Status</label>
      <select id="status" name="status"<?= classe_erro($erros, 'status') ?>>
        <?php foreach (STATUS_TRILHA as $k => $v): ?>
          <option value="<?= $k ?>" <?= $d['status'] === $k ? 'selected' : '' ?>><?= $v ?></option>
        <?php endforeach; ?>
      </select>
      <?= erro_campo($erros, 'status') ?>
    <?php endif; ?>

    <div class="acoes direita">
      <a class="btn sec" href="<?= $id ? 'trilha_ver.php?id=' . $id : 'trilhas.php' ?>">Cancelar</a>
      <button class="btn">Salvar trilha</button>
    </div>
  </form>
</div>
<?php rodape();
