<?php
declare(strict_types=1);

/** Escapa texto para HTML (proteção contra XSS). */
function e(?string $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

function redirecionar(string $pagina): never
{
    header('Location: ' . $pagina);
    exit;
}

function flash(string $tipo, string $mensagem): void
{
    $_SESSION['flash'][] = ['tipo' => $tipo, 'msg' => $mensagem];
}

function pegar_flashes(): array
{
    $itens = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $itens;
}

/** Token CSRF: todo formulário POST envia e o servidor confere. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function campo_csrf(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function exigir_post_com_csrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals(csrf_token(), (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(400);
        exit('Requisição inválida.');
    }
}

function data_br(?string $data): string
{
    if (!$data) {
        return '';
    }
    $d = DateTime::createFromFormat('Y-m-d', substr($data, 0, 10));
    return $d ? $d->format('d/m/Y') : '';
}

function hoje(): string
{
    return date('Y-m-d');
}

function numero_br(float $n, int $casas = 1): string
{
    $txt = number_format($n, $casas, ',', '.');
    return $casas > 0 ? rtrim(rtrim($txt, '0'), ',') : $txt;
}

function moeda(float $valor): string
{
    return 'R$ ' . number_format($valor, 2, ',', '.');
}

const AREAS = [
    'redes' => 'Redes',
    'nuvem' => 'Nuvem',
    'seguranca' => 'Segurança',
    'dados' => 'Dados',
    'desenvolvimento' => 'Desenvolvimento',
    'outra' => 'Outra',
];

const TIPOS_ETAPA = [
    'video' => 'Vídeo',
    'leitura' => 'Leitura',
    'laboratorio' => 'Laboratório',
    'simulado' => 'Simulado',
    'outro' => 'Outro',
];

const STATUS_TRILHA = [
    'ativa' => 'Ativa',
    'pausada' => 'Pausada',
    'concluida' => 'Concluída',
];
