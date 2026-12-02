<?php
// Adicionar e editar etapa (US06, RN03)
require __DIR__ . '/../src/bootstrap.php';
$u = exigir_login();

$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
if ($id) {
    $etapa = buscar_etapa($id, $u['id']);
    if (!$etapa) {
        flash('erro', 'Etapa não encontrada.');
        redirecionar('trilhas.php');
    }
    $trilhaId = (int) $etapa['trilha_id'];
    $d = $etapa;
} else {
    $trilhaId = (int) ($_GET['trilha_id'] ?? 0);
    $d = ['titulo' => '', 'tipo' => '', 'link' => '', 'horas_estimadas' => ''];
}

$trilha = buscar_trilha($trilhaId, $u['id']);
if (!$trilha) {
    flash('erro', 'Trilha não encontrada.');
    redirecionar('trilhas.php');
}

$erros = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigir_post_com_csrf();
    $d = array_merge($d, array_map('trim', $_POST));
    $erros = validar_etapa($d);
    if (!$erros) {
        salvar_etapa($d, $trilhaId, $id);
        flash('sucesso', $id ? 'Etapa atualizada.' : 'Etapa adicionada.');
        if (!$id && isset($_POST['continuar'])) {
            redirecionar('etapa_form.php?trilha_id=' . $trilhaId);
        }
        redirecionar('trilha_ver.php?id=' . $trilhaId);
    }
}

$horas = $d['horas_estimadas'] === '' ? '' : numero_br((float) str_replace(',', '.', (string) $d['horas_estimadas']));
cabecalho($id ? 'Editar etapa' : 'Nova etapa', 'trilhas');
?>
<div class="cartao medio">
  <p class="trilha-nav"><a href="trilhas.php">Minhas trilhas</a> › <a href="trilha_ver.php?id=<?= $trilhaId ?>"><?= e($trilha['titulo']) ?></a> › <?= $id ? 'Editar etapa' : 'Nova etapa' ?></p>
  <h1><?= $id ? 'Editar etapa' : 'Nova etapa' ?></h1>
  <form method="post" novalidate>
    <?= campo_csrf() ?>
    <label for="titulo">Título da etapa *</label>
    <input id="titulo" name="titulo" maxlength="150" value="<?= e($d['titulo']) ?>" placeholder="Ex.: Módulo 1 — Introdução" required<?= classe_erro($erros, 'titulo') ?>>
    <?= erro_campo($erros, 'titulo') ?>

    <div class="duas-colunas">
      <div>
        <label for="tipo">Tipo *</label>
        <select id="tipo" name="tipo" required<?= classe_erro($erros, 'tipo') ?>>
          <option value="">Escolha...</option>
          <?php foreach (TIPOS_ETAPA as $k => $v): ?>
            <option value="<?= $k ?>" <?= $d['tipo'] === $k ? 'selected' : '' ?>><?= $v ?></option>
          <?php endforeach; ?>
        </select>
        <?= erro_campo($erros, 'tipo') ?>
      </div>
      <div>
        <label for="horas_estimadas">Horas estimadas *</label>
        <input id="horas_estimadas" name="horas_estimadas" inputmode="decimal" value="<?= e($horas) ?>" placeholder="Ex.: 2,5" required<?= classe_erro($erros, 'horas_estimadas') ?>>
        <?= erro_campo($erros, 'horas_estimadas') ?>
      </div>
    </div>

    <label for="link">Link do material <small>(opcional)</small></label>
    <input id="link" name="link" type="url" value="<?= e($d['link'] ?? '') ?>" placeholder="https://..."<?= classe_erro($erros, 'link') ?>>
    <?= erro_campo($erros, 'link') ?>

    <div class="acoes direita">
      <a class="btn sec" href="trilha_ver.php?id=<?= $trilhaId ?>">Cancelar</a>
      <?php if (!$id): ?><button class="btn sec" name="continuar" value="1">Salvar e adicionar outra</button><?php endif; ?>
      <button class="btn">Salvar etapa</button>
    </div>
  </form>
</div>
<?php rodape();
