<?php
// Diferencial do sistema: progresso automático (RN04) e situação do prazo (RN05).
declare(strict_types=1);

/**
 * Calcula o resumo de uma trilha a partir das suas etapas.
 * $etapas: lista de arrays com 'horas_estimadas' e 'concluida'.
 */
function calcular_progresso(array $trilha, array $etapas, ?string $hoje = null): array
{
    $hoje ??= hoje();
    $total = count($etapas);
    $concluidas = 0;
    $horasRestantes = 0.0;
    foreach ($etapas as $et) {
        if ((int) $et['concluida'] === 1) {
            $concluidas++;
        } else {
            $horasRestantes += (float) $et['horas_estimadas'];
        }
    }
    $percentual = $total > 0 ? (int) round($concluidas / $total * 100) : 0;

    $inicio = new DateTime($trilha['data_inicio']);
    $meta = new DateTime($trilha['data_meta']);
    $agora = new DateTime($hoje);
    $diasTotais = max(1, (int) $inicio->diff($meta)->format('%r%a'));
    $diasDecorridos = (int) $inicio->diff($agora)->format('%r%a');
    $diasRestantes = (int) $agora->diff($meta)->format('%r%a');
    $tempoDecorrido = (int) round(min(100, max(0, $diasDecorridos / $diasTotais * 100)));

    if ($trilha['status'] === 'concluida') {
        $situacao = 'concluida';
    } elseif ($hoje > $trilha['data_meta']) {
        $situacao = 'atrasada';
    } elseif ($percentual < $tempoDecorrido - 10) {
        $situacao = 'em_risco';
    } else {
        $situacao = 'no_prazo';
    }

    $semanasRestantes = max(1, $diasRestantes) / 7;
    $ritmo = $horasRestantes > 0 ? $horasRestantes / $semanasRestantes : 0.0;

    return [
        'total' => $total,
        'concluidas' => $concluidas,
        'percentual' => $percentual,
        'horas_restantes' => $horasRestantes,
        'dias_restantes' => $diasRestantes,
        'tempo_decorrido' => $tempoDecorrido,
        'situacao' => $situacao,
        'ritmo_semanal' => $ritmo,
    ];
}

const SITUACOES = [
    'no_prazo' => ['No prazo', 'ok'],
    'em_risco' => ['Em risco', 'risco'],
    'atrasada' => ['Atrasada', 'atraso'],
    'concluida' => ['Concluída', 'ok'],
];

function selo_situacao(string $situacao): string
{
    [$texto, $classe] = SITUACOES[$situacao];
    return '<span class="tag ' . $classe . '">' . $texto . '</span>';
}

/** RN04 — marca a trilha como concluída quando todas as etapas estão feitas (e volta para ativa se desmarcar). */
function atualizar_status_pela_conclusao(int $trilhaId): void
{
    $st = db()->prepare('SELECT COUNT(*) AS total, SUM(concluida) AS feitas FROM etapa WHERE trilha_id = ?');
    $st->execute([$trilhaId]);
    $r = $st->fetch();
    $total = (int) $r['total'];
    $feitas = (int) $r['feitas'];

    if ($total > 0 && $feitas === $total) {
        db()->prepare("UPDATE trilha SET status = 'concluida' WHERE id = ?")->execute([$trilhaId]);
    } else {
        db()->prepare("UPDATE trilha SET status = 'ativa' WHERE id = ? AND status = 'concluida'")->execute([$trilhaId]);
    }
}
