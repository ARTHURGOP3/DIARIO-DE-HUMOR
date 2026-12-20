<?php
/**
 * Observação padrão: Esboço iniciado pelo Johnathan nas férias por tempo livre.
 * Etapa de responsabilidade de: Arthur Miguel Pedrozo Silva e Eduardo Nobuyuki Ariga (Back-end).
 * Sujeito a revisão, aprimoramento ou descarte pelos responsáveis no Módulo 3 (DTCC).
 *
 * US02 — Registro Diário de Humor (RF03, RF04, RF05).
 */

declare(strict_types=1);

const NIVEIS_HUMOR_PERMITIDOS = ['Feliz', 'Neutro', 'Triste'];

/**
 * Cria um registro de humor validando a escala estrita e observação opcional.
 *
 * @param int $usuarioId
 * @param string $nivelHumor
 * @param string|null $observacao
 * @param string $dataIso
 * @return array<string, mixed>
 */
function criarRegistroHumorEsboco(
    int $usuarioId,
    string $nivelHumor,
    ?string $observacao = null,
    string $dataIso = ''
): array {
    if ($usuarioId <= 0) {
        throw new InvalidArgumentException('Usuário inválido.');
    }
    if (!in_array($nivelHumor, NIVEIS_HUMOR_PERMITIDOS, true)) {
        throw new InvalidArgumentException('Nível de humor deve ser Feliz, Neutro ou Triste.');
    }

    $obs = $observacao !== null ? trim($observacao) : null;
    if ($obs === '') {
        $obs = null;
    }

    return [
        'usuario_id' => $usuarioId,
        'nivel_humor' => $nivelHumor,
        'observacao' => $obs,
        'registrado_em' => $dataIso !== '' ? $dataIso : date('Y-m-d H:i:s'),
    ];
}
