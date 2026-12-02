<?php
// Marcar ou desmarcar etapa como concluída (US07)
require __DIR__ . '/../src/bootstrap.php';
$u = exigir_login();
exigir_post_com_csrf();

$etapa = buscar_etapa((int) ($_POST['id'] ?? 0), $u['id']);
if (!$etapa) {
    flash('erro', 'Etapa não encontrada.');
    redirecionar('trilhas.php');
}
$concluiu = alternar_conclusao($etapa);
$trilha = buscar_trilha((int) $etapa['trilha_id'], $u['id']);
if ($concluiu && $trilha['status'] === 'concluida') {
    flash('sucesso', 'Todas as etapas concluídas: trilha finalizada!');
} else {
    flash('sucesso', $concluiu ? 'Etapa marcada como concluída.' : 'Etapa desmarcada.');
}
redirecionar('trilha_ver.php?id=' . (int) $etapa['trilha_id']);
