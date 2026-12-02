<?php
// Excluir etapa (US06). A confirmação é pedida na tela antes do envio.
require __DIR__ . '/../src/bootstrap.php';
$u = exigir_login();
exigir_post_com_csrf();

$etapa = buscar_etapa((int) ($_POST['id'] ?? 0), $u['id']);
if (!$etapa) {
    flash('erro', 'Etapa não encontrada.');
    redirecionar('trilhas.php');
}
excluir_etapa($etapa);
flash('sucesso', 'Etapa excluída.');
redirecionar('trilha_ver.php?id=' . (int) $etapa['trilha_id']);
