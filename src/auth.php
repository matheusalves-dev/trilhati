<?php
// Login, sessão e permissões por perfil (RN01, RN07, RN08).
declare(strict_types=1);

function usuario_logado(): ?array
{
    return $_SESSION['usuario'] ?? null;
}

function exigir_login(): array
{
    $u = usuario_logado();
    if (!$u) {
        flash('erro', 'Faça login para continuar.');
        redirecionar('index.php');
    }
    return $u;
}

function exigir_admin(): array
{
    $u = exigir_login();
    if ($u['perfil'] !== 'admin') {
        http_response_code(403);
        exit('Acesso permitido somente ao administrador.');
    }
    return $u;
}

function eh_admin(): bool
{
    return (usuario_logado()['perfil'] ?? '') === 'admin';
}

/** Confere e-mail e senha (hash). Retorna o usuário ou null. */
function autenticar(string $email, string $senha): ?array
{
    $st = db()->prepare('SELECT id, nome, email, senha_hash, perfil FROM usuario WHERE email = ?');
    $st->execute([mb_strtolower(trim($email))]);
    $u = $st->fetch();
    if (!$u || !password_verify($senha, $u['senha_hash'])) {
        return null;
    }
    return $u;
}

function iniciar_sessao(array $u): void
{
    session_regenerate_id(true);
    $_SESSION['usuario'] = [
        'id' => (int) $u['id'],
        'nome' => $u['nome'],
        'email' => $u['email'],
        'perfil' => $u['perfil'],
    ];
}
