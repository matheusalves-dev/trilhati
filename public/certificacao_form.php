<?php
// Cadastrar e editar certificação — somente administrador (US09, RN08)
require __DIR__ . '/../src/bootstrap.php';
exigir_admin();

$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
$d = ['nome' => '', 'emissor' => '', 'area' => '', 'gratuita' => 0, 'custo' => '', 'link_oficial' => ''];
if ($id) {
    $d = buscar_certificacao($id);
    if (!$d) {
        flash('erro', 'Certificação não encontrada.');
        redirecionar('certificacoes.php');
    }
}

$erros = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigir_post_com_csrf();
    $d = array_merge($d, array_map('trim', $_POST));
    $d['gratuita'] = isset($_POST['gratuita']) ? 1 : 0;
    $erros = validar_certificacao($d);
    if (!$erros) {
        salvar_certificacao($d, $id);
        flash('sucesso', $id ? 'Certificação atualizada.' : 'Certificação cadastrada.');
        redirecionar('certificacoes.php');
    }
}

$custo = ($d['custo'] === '' || $d['custo'] === null) ? '' : number_format((float) str_replace(',', '.', (string) $d['custo']), 2, ',', '');
cabecalho($id ? 'Editar certificação' : 'Nova certificação', 'certificacoes');
?>
<div class="cartao medio">
  <p class="trilha-nav"><a href="certificacoes.php">Certificações</a> › <?= $id ? 'Editar' : 'Nova' ?></p>
  <h1><?= $id ? 'Editar certificação' : 'Nova certificação' ?></h1>
  <form method="post" novalidate>
    <?= campo_csrf() ?>
    <label for="nome">Nome *</label>
    <input id="nome" name="nome" maxlength="120" value="<?= e($d['nome']) ?>" required<?= classe_erro($erros, 'nome') ?>>
    <?= erro_campo($erros, 'nome') ?>

    <div class="duas-colunas">
      <div>
        <label for="emissor">Emissor *</label>
        <input id="emissor" name="emissor" maxlength="80" value="<?= e($d['emissor']) ?>" placeholder="Ex.: Cisco, AWS, Microsoft" required<?= classe_erro($erros, 'emissor') ?>>
        <?= erro_campo($erros, 'emissor') ?>
      </div>
      <div>
        <label for="area">Área *</label>
        <select id="area" name="area" required<?= classe_erro($erros, 'area') ?>>
          <option value="">Escolha...</option>
          <?php foreach (AREAS as $k => $v): ?>
            <option value="<?= $k ?>" <?= $d['area'] === $k ? 'selected' : '' ?>><?= $v ?></option>
          <?php endforeach; ?>
        </select>
        <?= erro_campo($erros, 'area') ?>
      </div>
    </div>

    <label class="checkbox"><input type="checkbox" id="gratuita" name="gratuita" value="1" <?= (int) $d['gratuita'] === 1 ? 'checked' : '' ?>> Certificação gratuita</label>

    <div id="bloco-custo">
      <label for="custo">Custo *</label>
      <input id="custo" name="custo" inputmode="decimal" value="<?= e($custo) ?>" placeholder="Ex.: 500,00"<?= classe_erro($erros, 'custo') ?>>
      <?= erro_campo($erros, 'custo') ?>
    </div>

    <label for="link_oficial">Link oficial <small>(opcional)</small></label>
    <input id="link_oficial" name="link_oficial" type="url" value="<?= e($d['link_oficial'] ?? '') ?>" placeholder="https://..."<?= classe_erro($erros, 'link_oficial') ?>>
    <?= erro_campo($erros, 'link_oficial') ?>

    <div class="acoes direita">
      <a class="btn sec" href="certificacoes.php">Cancelar</a>
      <button class="btn">Salvar certificação</button>
    </div>
  </form>
</div>
<?php rodape();
