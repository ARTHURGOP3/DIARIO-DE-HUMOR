<?php
/**
 * Observação padrão: Esboço iniciado pelo Johnathan nas férias por tempo livre.
 * Etapa de responsabilidade de: Arthur Miguel Pedrozo Silva, Isabelly Evangelista Gois e Adrielle Maciel de Sena.
 * Sujeito a revisão, aprimoramento ou descarte pelos responsáveis no Módulo 3 (DTCC).
 *
 * US04 — Dashboard Semanal e Mensal (RF07, RF08).
 */

declare(strict_types=1);

/**
 * Consolida totais e percentuais por nível de humor a partir de uma lista de registros.
 *
 * @param array<int, array<string, mixed>> $registros
 * @return array<string, mixed>
 */
function resumirDashboardEsboco(array $registros): array
{
    $contagem = ['Feliz' => 0, 'Neutro' => 0, 'Triste' => 0];
    foreach ($registros as $reg) {
        $nivel = (string) ($reg['nivel_humor'] ?? '');
        if (array_key_exists($nivel, $contagem)) {
            $contagem[$nivel]++;
        }
    }

    $total = array_sum($contagem);
    $percentuais = [];
    foreach ($contagem as $nivel => $qtd) {
        $percentuais[$nivel] = $total > 0 ? round(($qtd / $total) * 100, 1) : 0.0;
    }

    return [
        'total' => $total,
        'contagem' => $contagem,
        'percentuais' => $percentuais,
    ];
}
