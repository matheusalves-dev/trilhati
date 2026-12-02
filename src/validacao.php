<?php
// Validações no servidor, seguindo as regras de negócio da Unidade 1.
declare(strict_types=1);

function data_valida(string $data): bool
{
    $d = DateTime::createFromFormat('!Y-m-d', $data);
    return $d !== false && $d->format('Y-m-d') === $data;
}

function link_valido(string $link): bool
{
    return (bool) preg_match('#^https?://#i', $link) && filter_var($link, FILTER_VALIDATE_URL) !== false;
}

/** RN01 — cadastro de usuário. */
function validar_usuario(array $d): array
{
    $erros = [];
    if (mb_strlen(trim($d['nome'] ?? '')) < 3) {
        $erros['nome'] = 'Informe seu nome (mínimo de 3 letras).';
    }
    $email = mb_strtolower(trim($d['email'] ?? ''));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros['email'] = 'Informe um e-mail válido.';
    } elseif (email_existe($email)) {
        $erros['email'] = 'Este e-mail já está cadastrado.';
    }
    if (mb_strlen($d['senha'] ?? '') < 8) {
        $erros['senha'] = 'A senha deve ter no mínimo 8 caracteres.';
    } elseif (($d['senha'] ?? '') !== ($d['senha2'] ?? '')) {
        $erros['senha2'] = 'As senhas não conferem.';
    }
    return $erros;
}

/** RN02 — trilha. Na edição, a data-meta só precisa ser futura se for alterada. */
function validar_trilha(array $d, ?array $original = null): array
{
    $erros = [];
    $titulo = trim($d['titulo'] ?? '');
    if ($titulo === '') {
        $erros['titulo'] = 'Informe o título da trilha.';
    } elseif (mb_strlen($titulo) > 120) {
        $erros['titulo'] = 'O título pode ter no máximo 120 caracteres.';
    }
    if (mb_strlen(trim($d['objetivo'] ?? '')) > 255) {
        $erros['objetivo'] = 'O objetivo pode ter no máximo 255 caracteres.';
    }
    if (($d['certificacao_id'] ?? '') !== '' && !buscar_certificacao((int) $d['certificacao_id'])) {
        $erros['certificacao_id'] = 'Certificação inválida.';
    }

    $inicio = $d['data_inicio'] ?? '';
    $meta = $d['data_meta'] ?? '';
    if (!data_valida($inicio)) {
        $erros['data_inicio'] = 'Informe a data de início.';
    }
    if (!data_valida($meta)) {
        $erros['data_meta'] = 'Informe a data-meta.';
    } else {
        $mudouMeta = $original === null || $original['data_meta'] !== $meta;
        if ($mudouMeta && $meta <= hoje()) {
            $erros['data_meta'] = 'A data-meta deve ser futura.';
        } elseif (data_valida($inicio) && $meta <= $inicio) {
            $erros['data_meta'] = 'A data-meta deve ser depois da data de início.';
        }
    }
    if ($original !== null && !array_key_exists($d['status'] ?? '', STATUS_TRILHA)) {
        $erros['status'] = 'Status inválido.';
    }
    return $erros;
}

/** RN03 — etapa. */
function validar_etapa(array $d): array
{
    $erros = [];
    $titulo = trim($d['titulo'] ?? '');
    if ($titulo === '') {
        $erros['titulo'] = 'Informe o título da etapa.';
    } elseif (mb_strlen($titulo) > 150) {
        $erros['titulo'] = 'O título pode ter no máximo 150 caracteres.';
    }
    if (!array_key_exists($d['tipo'] ?? '', TIPOS_ETAPA)) {
        $erros['tipo'] = 'Escolha o tipo da etapa.';
    }
    $horas = str_replace(',', '.', trim((string) ($d['horas_estimadas'] ?? '')));
    if (!is_numeric($horas) || (float) $horas <= 0) {
        $erros['horas_estimadas'] = 'As horas estimadas devem ser maiores que zero.';
    } elseif ((float) $horas > 999) {
        $erros['horas_estimadas'] = 'Informe no máximo 999 horas.';
    }
    $link = trim($d['link'] ?? '');
    if ($link !== '' && !link_valido($link)) {
        $erros['link'] = 'O link deve começar com http:// ou https://.';
    }
    return $erros;
}

/** US09 — certificação (somente administrador). */
function validar_certificacao(array $d): array
{
    $erros = [];
    if (trim($d['nome'] ?? '') === '') {
        $erros['nome'] = 'Informe o nome da certificação.';
    }
    if (trim($d['emissor'] ?? '') === '') {
        $erros['emissor'] = 'Informe o emissor.';
    }
    if (!array_key_exists($d['area'] ?? '', AREAS)) {
        $erros['area'] = 'Escolha a área.';
    }
    $gratuita = !empty($d['gratuita']);
    $custo = str_replace(',', '.', trim((string) ($d['custo'] ?? '')));
    if (!$gratuita && (!is_numeric($custo) || (float) $custo <= 0)) {
        $erros['custo'] = 'Para certificação paga, informe o custo (maior que zero).';
    }
    $link = trim($d['link_oficial'] ?? '');
    if ($link !== '' && !link_valido($link)) {
        $erros['link_oficial'] = 'O link deve começar com http:// ou https://.';
    }
    return $erros;
}
