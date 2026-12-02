<?php
// Lê o arquivo .env da raiz do projeto (credenciais fora do código).
declare(strict_types=1);

function carregar_env(string $arquivo): void
{
    if (!is_file($arquivo)) {
        return;
    }
    foreach (file($arquivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $linha) {
        $linha = trim($linha);
        if ($linha === '' || str_starts_with($linha, '#') || !str_contains($linha, '=')) {
            continue;
        }
        [$chave, $valor] = array_map('trim', explode('=', $linha, 2));
        $valor = trim($valor, "\"'");
        if (getenv($chave) === false) {
            putenv("$chave=$valor");
        }
    }
}

function env(string $chave, string $padrao = ''): string
{
    $valor = getenv($chave);
    return $valor === false ? $padrao : $valor;
}

carregar_env(dirname(__DIR__) . '/.env');
