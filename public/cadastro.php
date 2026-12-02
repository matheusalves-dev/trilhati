<?php
// Cadastro de estudante (US01, RN01)
require __DIR__ . '/../src/bootstrap.php';

if (usuario_logado()) {
    redirecionar('trilhas.php');
}

$d = ['nome' => '', 'email' => ''];
$erros = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigir_post_com_csrf();
    $d = $_POST;
    $erros = validar_usuario($d);
    if (!$erros) {
        $id = criar_usuario($d);
        iniciar_sessao(['id' => $id, 'nome' => trim($d['nome']), 'email' => mb_strtolower(trim($d['email'])), 'perfil' => 'estudante']);
        flash('sucesso', 'Conta criada! Agora crie sua primeira trilha de estudo.');
        redirecionar('trilhas.php');
    }
}

cabecalho('Criar conta');
?>
<div class="cartao estreito">
  <h1>Criar conta</h1>
  <p class="sub">Cadastre-se para organizar suas trilhas de estudo.</p>
  <form method="post" novalidate>
    <?= campo_csrf() ?>
    <label for="nome">Nome *</label>
    <input id="nome" name="nome" value="<?= e($d['nome'] ?? '') ?>" required<?= classe_erro($erros, 'nome') ?>>
    <?= erro_campo($erros, 'nome') ?>
    <label for="email">E-mail *</label>
    <input id="email" name="email" type="email" value="<?= e($d['email'] ?? '') ?>" required<?= classe_erro($erros, 'email') ?>>
    <?= erro_campo($erros, 'email') ?>
    <label for="senha">Senha * <small>(mínimo de 8 caracteres)</small></label>
    <input id="senha" name="senha" type="password" minlength="8" required<?= classe_erro($erros, 'senha') ?>>
    <?= erro_campo($erros, 'senha') ?>
    <label for="senha2">Confirmar senha *</label>
    <input id="senha2" name="senha2" type="password" required<?= classe_erro($erros, 'senha2') ?>>
    <?= erro_campo($erros, 'senha2') ?>
    <div class="acoes">
      <a class="btn sec" href="index.php">Voltar</a>
      <button class="btn">Criar conta</button>
    </div>
  </form>
</div>
<?php rodape();
