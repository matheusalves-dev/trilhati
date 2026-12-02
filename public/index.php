<?php
// Tela 1 — Login (US01)
require __DIR__ . '/../src/bootstrap.php';

if (usuario_logado()) {
    redirecionar('trilhas.php');
}

$email = '';
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigir_post_com_csrf();
    $email = trim($_POST['email'] ?? '');
    $senha = (string) ($_POST['senha'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $senha === '') {
        $erro = 'Informe um e-mail válido e a senha.';
    } elseif ($u = autenticar($email, $senha)) {
        iniciar_sessao($u);
        redirecionar('trilhas.php');
    } else {
        $erro = 'E-mail ou senha inválidos. Tente novamente.';
    }
}

cabecalho('Entrar');
?>
<div class="login">
  <section class="login-lado">
    <div class="logo grande">Trilha<span>TI</span></div>
    <p>Organize seus estudos e conquiste suas certificações de T.I. com prazo e progresso sob controle.</p>
  </section>
  <section class="login-form">
    <h1>Entrar</h1>
    <p class="sub">Acesse sua conta para continuar seus estudos.</p>
    <?php if ($erro): ?><div class="alerta erro" role="alert"><?= e($erro) ?></div><?php endif; ?>
    <form method="post" novalidate>
      <?= campo_csrf() ?>
      <label for="email">E-mail</label>
      <input id="email" name="email" type="email" value="<?= e($email) ?>" required autocomplete="email">
      <label for="senha">Senha</label>
      <input id="senha" name="senha" type="password" required autocomplete="current-password">
      <button class="btn largo">Entrar</button>
    </form>
    <p class="centro">Ainda não tem conta? <a href="cadastro.php">Cadastre-se</a></p>
  </section>
</div>
<?php rodape();
