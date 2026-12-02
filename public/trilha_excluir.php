<?php
// Excluir trilha e suas etapas (US05, RN06). A confirmação é pedida na tela antes do envio.
require __DIR__ . '/../src/bootstrap.php';
$u = exigir_login();
exigir_post_com_csrf();

if (excluir_trilha((int) ($_POST['id'] ?? 0), $u['id'])) {
    flash('sucesso', 'Trilha excluída.');
} else {
    flash('erro', 'Trilha não encontrada.');
}
redirecionar('trilhas.php');
