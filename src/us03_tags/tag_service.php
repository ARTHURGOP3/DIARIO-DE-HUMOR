<?php
/**
 * Observação padrão: Esboço iniciado pelo Johnathan nas férias por tempo livre.
 * Etapa de responsabilidade de: Arthur Miguel Pedrozo Silva e Eduardo Nobuyuki Ariga (Back-end).
 * Sujeito a revisão, aprimoramento ou descarte pelos responsáveis no Módulo 3 (DTCC).
 *
 * US03 — Tags de Contexto Opcionais (RF06, RF07).
 */

declare(strict_types=1);

/**
 * Normaliza e remove duplicidades de uma lista opcional de tags de contexto.
 *
 * @param array<int, string> $tags
 * @return array<int, string>
 */
function normalizarTagsEsboco(array $tags): array
{
    $resultado = [];
    foreach ($tags as $tag) {
        $limpa = mb_strtolower(trim($tag));
        if ($limpa !== '' && !in_array($limpa, $resultado, true)) {
            $resultado[] = $limpa;
        }
    }
    return $resultado;
}
