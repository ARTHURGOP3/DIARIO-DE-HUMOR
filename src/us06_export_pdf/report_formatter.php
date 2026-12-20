<?php
/**
 * Observação padrão: Esboço iniciado pelo Johnathan nas férias por tempo livre.
 * Etapa de responsabilidade de: Arthur Miguel Pedrozo Silva (Back-end) e Johnathan Wellington Pereira (PO/QA).
 * Sujeito a revisão, aprimoramento ou descarte pelos responsáveis no Módulo 3 (DTCC).
 *
 * US06 — Exportação de Histórico para PDF (RF11, RF12, RNF02).
 */

declare(strict_types=1);

/**
 * Gera HTML estruturado e sanitizado contra XSS para renderização/impressão em PDF.
 *
 * @param string $nomeUsuario
 * @param array<int, array<string, mixed>> $registros
 */
function formatarRelatorioHtmlEsboco(string $nomeUsuario, array $registros): string
{
    $nomeSeguro = htmlspecialchars($nomeUsuario, ENT_QUOTES, 'UTF-8');
    $linhas = [];

    foreach ($registros as $reg) {
        $data = htmlspecialchars((string) ($reg['registrado_em'] ?? ''), ENT_QUOTES, 'UTF-8');
        $humor = htmlspecialchars((string) ($reg['nivel_humor'] ?? ''), ENT_QUOTES, 'UTF-8');
        $obs = htmlspecialchars((string) ($reg['observacao'] ?? '—'), ENT_QUOTES, 'UTF-8');
        $linhas[] = "<tr><td>{$data}</td><td>{$humor}</td><td>{$obs}</td></tr>";
    }

    $corpo = implode("\n", $linhas);
    return "<section><h1>Relatório de Humor — {$nomeSeguro}</h1><table><tbody>{$corpo}</tbody></table></section>";
}
