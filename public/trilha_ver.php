<?php
// Tela 4 — Detalhe da trilha: etapas (US06, US07), progresso e situação do prazo (US08)
require __DIR__ . '/../src/bootstrap.php';
$u = exigir_login();

$t = buscar_trilha((int) ($_GET['id'] ?? 0), $u['id']);
if (!$t) {
    flash('erro', 'Trilha não encontrada.');
    redirecionar('trilhas.php');
}
$etapas = listar_etapas((int) $t['id']);
$r = calcular_progresso($t, $etapas);

cabecalho($t['titulo'], 'trilhas');
?>
<p class="trilha-nav"><a href="trilhas.php">Minhas trilhas</a> › <?= e($t['titulo']) ?></p>
<div class="titulo-linha">
  <div>
    <h1><?= e($t['titulo']) ?></h1>
    <p class="sub">
      Meta: <?= data_br($t['data_meta']) ?>
      <?php if ($r['dias_restantes'] >= 0 && $t['status'] !== 'concluida'): ?>• faltam <?= $r['dias_restantes'] ?> dia(s)<?php endif; ?>
      • <?= numero_br($r['horas_restantes']) ?> h restantes • Status: <?= STATUS_TRILHA[$t['status']] ?>
    </p>
    <?php if ($t['objetivo']): ?><p class="objetivo"><?= e($t['objetivo']) ?></p><?php endif; ?>
  </div>
  <div class="acoes">
    <a class="btn sec" href="trilha_form.php?id=<?= (int) $t['id'] ?>">Editar trilha</a>
    <a class="btn" href="etapa_form.php?trilha_id=<?= (int) $t['id'] ?>">+ Nova etapa</a>
  </div>
</div>

<div class="detalhe">
  <section class="cartao">
    <?php if (!$etapas): ?>
      <div class="vazio">
        <p><strong>Esta trilha ainda não tem etapas.</strong></p>
        <p>Divida o conteúdo em partes menores: vídeos, leituras, laboratórios e simulados.</p>
        <a class="btn" href="etapa_form.php?trilha_id=<?= (int) $t['id'] ?>">+ Adicionar a primeira etapa</a>
      </div>
    <?php else: ?>
    <table class="tabela">
      <thead><tr><th>Feita</th><th>Etapa</th><th>Tipo</th><th class="num">Horas</th><th>Ações</th></tr></thead>
      <tbody>
      <?php foreach ($etapas as $et): $feita = (int) $et['concluida'] === 1; ?>
        <tr class="<?= $feita ? 'feita' : '' ?>">
          <td>
            <form method="post" action="etapa_toggle.php">
              <?= campo_csrf() ?><input type="hidden" name="id" value="<?= (int) $et['id'] ?>">
              <button class="check <?= $feita ? 'on' : '' ?>" aria-label="<?= $feita ? 'Desmarcar' : 'Marcar' ?> etapa como concluída" title="<?= $feita ? 'Concluída em ' . data_br($et['data_conclusao']) . ' — clique para desmarcar' : 'Marcar como concluída' ?>"><?= $feita ? '✓' : '' ?></button>
            </form>
          </td>
          <td class="etapa-titulo">
            <?= e($et['titulo']) ?>
            <?php if ($et['link']): ?> <a class="link" href="<?= e($et['link']) ?>" target="_blank" rel="noopener">abrir ↗</a><?php endif; ?>
          </td>
          <td><span class="tag tipo-<?= e($et['tipo']) ?>"><?= TIPOS_ETAPA[$et['tipo']] ?></span></td>
          <td class="num"><?= numero_br((float) $et['horas_estimadas']) ?> h</td>
          <td class="acoes-linha">
            <a class="link" href="etapa_form.php?id=<?= (int) $et['id'] ?>">Editar</a>
            <form method="post" action="etapa_excluir.php" data-confirm="Excluir a etapa “<?= e($et['titulo']) ?>”?">
              <?= campo_csrf() ?><input type="hidden" name="id" value="<?= (int) $et['id'] ?>">
              <button class="link perigo">Excluir</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </section>

  <aside class="lateral">
    <div class="cartao">
      <p class="rotulo">Progresso</p>
      <p class="grande-num"><?= $r['percentual'] ?>%</p>
      <div class="barra <?= $r['situacao'] ?>"><i style="width: <?= $r['percentual'] ?>%"></i></div>
      <p class="sub"><?= $r['concluidas'] ?> de <?= $r['total'] ?> etapas concluídas</p>
    </div>
    <div class="cartao">
      <p class="rotulo">Situação do prazo</p>
      <p><?= selo_situacao($r['situacao']) ?></p>
      <p class="sub">
        <?php if ($r['situacao'] === 'concluida'): ?>Parabéns, trilha concluída!
        <?php elseif ($r['situacao'] === 'atrasada'): ?>A data-meta já passou. Edite a trilha para definir uma nova data.
        <?php else: ?>Tempo decorrido: <?= $r['tempo_decorrido'] ?>% do prazo. Ritmo necessário: ~<?= numero_br($r['ritmo_semanal']) ?> h por semana.
        <?php endif; ?>
      </p>
    </div>
    <div class="cartao">
      <p class="rotulo">Certificação</p>
      <?php if ($t['cert_nome']): ?>
        <p><strong><?= e($t['cert_nome']) ?></strong></p>
        <p class="sub"><?= e($t['cert_emissor']) ?> •
          <?= $t['cert_gratuita'] ? 'Gratuita' : ($t['cert_custo'] !== null ? 'Paga — ' . moeda((float) $t['cert_custo']) : 'Paga (consulte o valor no site oficial)') ?></p>
        <?php if ($t['cert_link']): ?><a class="link" href="<?= e($t['cert_link']) ?>" target="_blank" rel="noopener">Página oficial ↗</a><?php endif; ?>
      <?php else: ?>
        <p class="sub">Trilha livre, sem certificação-alvo.</p>
      <?php endif; ?>
    </div>
  </aside>
</div>
<?php rodape();
