<?php
// Acesso ao banco: todas as consultas são preparadas (proteção contra SQL Injection).
// Trilhas e etapas sempre filtram pelo usuário logado (RN07).
declare(strict_types=1);

/* ---------------- Usuários ---------------- */

function email_existe(string $email): bool
{
    $st = db()->prepare('SELECT 1 FROM usuario WHERE email = ?');
    $st->execute([$email]);
    return (bool) $st->fetchColumn();
}

function criar_usuario(array $d): int
{
    $st = db()->prepare('INSERT INTO usuario (nome, email, senha_hash, perfil) VALUES (?, ?, ?, ?)');
    $st->execute([
        trim($d['nome']),
        mb_strtolower(trim($d['email'])),
        password_hash($d['senha'], PASSWORD_DEFAULT),
        'estudante',
    ]);
    return (int) db()->lastInsertId();
}

/* ---------------- Certificações ---------------- */

function listar_certificacoes(array $filtro = []): array
{
    $sql = 'SELECT c.*, (SELECT COUNT(*) FROM trilha t WHERE t.certificacao_id = c.id) AS usos FROM certificacao c WHERE 1 = 1';
    $params = [];
    if (!empty($filtro['area']) && array_key_exists($filtro['area'], AREAS)) {
        $sql .= ' AND c.area = ?';
        $params[] = $filtro['area'];
    }
    if (($filtro['tipo'] ?? '') === 'gratuita') {
        $sql .= ' AND c.gratuita = 1';
    } elseif (($filtro['tipo'] ?? '') === 'paga') {
        $sql .= ' AND c.gratuita = 0';
    }
    if (!empty($filtro['q'])) {
        $sql .= ' AND (c.nome LIKE ? OR c.emissor LIKE ?)';
        $params[] = '%' . $filtro['q'] . '%';
        $params[] = '%' . $filtro['q'] . '%';
    }
    $sql .= ' ORDER BY c.nome';
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st->fetchAll();
}

function buscar_certificacao(int $id): ?array
{
    $st = db()->prepare('SELECT * FROM certificacao WHERE id = ?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

function dados_certificacao(array $d): array
{
    $gratuita = !empty($d['gratuita']) ? 1 : 0;
    $custo = str_replace(',', '.', trim((string) ($d['custo'] ?? '')));
    $link = trim($d['link_oficial'] ?? '');
    return [
        trim($d['nome']),
        trim($d['emissor']),
        $d['area'],
        $gratuita,
        $gratuita ? null : (float) $custo,
        $link === '' ? null : $link,
    ];
}

function salvar_certificacao(array $d, ?int $id = null): int
{
    $valores = dados_certificacao($d);
    if ($id === null) {
        $st = db()->prepare('INSERT INTO certificacao (nome, emissor, area, gratuita, custo, link_oficial) VALUES (?, ?, ?, ?, ?, ?)');
        $st->execute($valores);
        return (int) db()->lastInsertId();
    }
    $st = db()->prepare('UPDATE certificacao SET nome = ?, emissor = ?, area = ?, gratuita = ?, custo = ?, link_oficial = ? WHERE id = ?');
    $st->execute([...$valores, $id]);
    return $id;
}

function certificacao_em_uso(int $id): bool
{
    $st = db()->prepare('SELECT COUNT(*) FROM trilha WHERE certificacao_id = ?');
    $st->execute([$id]);
    return (int) $st->fetchColumn() > 0;
}

function excluir_certificacao(int $id): void
{
    db()->prepare('DELETE FROM certificacao WHERE id = ?')->execute([$id]);
}

/* ---------------- Trilhas ---------------- */

function listar_trilhas(int $usuarioId, array $filtro = []): array
{
    $sql = 'SELECT t.*, c.nome AS cert_nome, c.emissor AS cert_emissor, c.area AS cert_area, c.gratuita AS cert_gratuita
            FROM trilha t LEFT JOIN certificacao c ON c.id = t.certificacao_id
            WHERE t.usuario_id = ?';
    $params = [$usuarioId];
    if (!empty($filtro['q'])) {
        $sql .= ' AND (t.titulo LIKE ? OR c.nome LIKE ?)';
        $params[] = '%' . $filtro['q'] . '%';
        $params[] = '%' . $filtro['q'] . '%';
    }
    if (!empty($filtro['status']) && array_key_exists($filtro['status'], STATUS_TRILHA)) {
        $sql .= ' AND t.status = ?';
        $params[] = $filtro['status'];
    }
    if (!empty($filtro['area']) && array_key_exists($filtro['area'], AREAS)) {
        $sql .= ' AND c.area = ?';
        $params[] = $filtro['area'];
    }
    $sql .= ' ORDER BY t.data_meta, t.id';
    $st = db()->prepare($sql);
    $st->execute($params);
    $trilhas = $st->fetchAll();

    foreach ($trilhas as &$t) {
        $t['resumo'] = calcular_progresso($t, listar_etapas((int) $t['id']));
    }
    return $trilhas;
}

function buscar_trilha(int $id, int $usuarioId): ?array
{
    $st = db()->prepare('SELECT t.*, c.nome AS cert_nome, c.emissor AS cert_emissor, c.gratuita AS cert_gratuita,
                                c.custo AS cert_custo, c.link_oficial AS cert_link
                         FROM trilha t LEFT JOIN certificacao c ON c.id = t.certificacao_id
                         WHERE t.id = ? AND t.usuario_id = ?');
    $st->execute([$id, $usuarioId]);
    return $st->fetch() ?: null;
}

function salvar_trilha(array $d, int $usuarioId, ?int $id = null): int
{
    $cert = ($d['certificacao_id'] ?? '') === '' ? null : (int) $d['certificacao_id'];
    $objetivo = trim($d['objetivo'] ?? '');
    $valores = [$cert, trim($d['titulo']), $objetivo === '' ? null : $objetivo, $d['data_inicio'], $d['data_meta']];

    if ($id === null) {
        $st = db()->prepare("INSERT INTO trilha (usuario_id, certificacao_id, titulo, objetivo, data_inicio, data_meta, status)
                             VALUES (?, ?, ?, ?, ?, ?, 'ativa')");
        $st->execute([$usuarioId, ...$valores]);
        return (int) db()->lastInsertId();
    }
    $st = db()->prepare('UPDATE trilha SET certificacao_id = ?, titulo = ?, objetivo = ?, data_inicio = ?, data_meta = ?, status = ?
                         WHERE id = ? AND usuario_id = ?');
    $st->execute([...$valores, $d['status'], $id, $usuarioId]);
    return $id;
}

/** RN06 — exclui a trilha e suas etapas juntas (transação). */
function excluir_trilha(int $id, int $usuarioId): bool
{
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $st = $pdo->prepare('SELECT id FROM trilha WHERE id = ? AND usuario_id = ?');
        $st->execute([$id, $usuarioId]);
        if (!$st->fetchColumn()) {
            $pdo->rollBack();
            return false;
        }
        $pdo->prepare('DELETE FROM etapa WHERE trilha_id = ?')->execute([$id]);
        $pdo->prepare('DELETE FROM trilha WHERE id = ? AND usuario_id = ?')->execute([$id, $usuarioId]);
        $pdo->commit();
        return true;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

/* ---------------- Etapas ---------------- */

function listar_etapas(int $trilhaId): array
{
    $st = db()->prepare('SELECT * FROM etapa WHERE trilha_id = ? ORDER BY id');
    $st->execute([$trilhaId]);
    return $st->fetchAll();
}

/** Busca a etapa garantindo que a trilha dela é do usuário logado. */
function buscar_etapa(int $id, int $usuarioId): ?array
{
    $st = db()->prepare('SELECT e.* FROM etapa e JOIN trilha t ON t.id = e.trilha_id WHERE e.id = ? AND t.usuario_id = ?');
    $st->execute([$id, $usuarioId]);
    return $st->fetch() ?: null;
}

function salvar_etapa(array $d, int $trilhaId, ?int $id = null): int
{
    $link = trim($d['link'] ?? '');
    $valores = [
        trim($d['titulo']),
        $d['tipo'],
        $link === '' ? null : $link,
        (float) str_replace(',', '.', (string) $d['horas_estimadas']),
    ];
    if ($id === null) {
        $st = db()->prepare('INSERT INTO etapa (trilha_id, titulo, tipo, link, horas_estimadas) VALUES (?, ?, ?, ?, ?)');
        $st->execute([$trilhaId, ...$valores]);
        $novo = (int) db()->lastInsertId();
        atualizar_status_pela_conclusao($trilhaId);
        return $novo;
    }
    $st = db()->prepare('UPDATE etapa SET titulo = ?, tipo = ?, link = ?, horas_estimadas = ? WHERE id = ?');
    $st->execute([...$valores, $id]);
    return $id;
}

/** US07 — marca ou desmarca a etapa e registra a data de conclusão. */
function alternar_conclusao(array $etapa): bool
{
    $nova = (int) $etapa['concluida'] === 1 ? 0 : 1;
    $st = db()->prepare('UPDATE etapa SET concluida = ?, data_conclusao = ? WHERE id = ?');
    $st->execute([$nova, $nova ? hoje() : null, $etapa['id']]);
    atualizar_status_pela_conclusao((int) $etapa['trilha_id']);
    return (bool) $nova;
}

function excluir_etapa(array $etapa): void
{
    db()->prepare('DELETE FROM etapa WHERE id = ?')->execute([$etapa['id']]);
    atualizar_status_pela_conclusao((int) $etapa['trilha_id']);
}
