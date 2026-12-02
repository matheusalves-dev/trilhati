<?php
// Excluir certificação — somente administrador; bloqueada se estiver em uso (RN08)
require __DIR__ . '/../src/bootstrap.php';
exigir_admin();
exigir_post_com_csrf();

$id = (int) ($_POST['id'] ?? 0);
if (!buscar_certificacao($id)) {
    flash('erro', 'Certificação não encontrada.');
} elseif (certificacao_em_uso($id)) {
    flash('erro', 'Não é possível excluir: esta certificação é usada em uma ou mais trilhas.');
} else {
    excluir_certificacao($id);
    flash('sucesso', 'Certificação excluída.');
}
redirecionar('certificacoes.php');
