<?php
/**
 * Observação padrão: Esboço iniciado pelo Johnathan nas férias por tempo livre.
 * Etapa de responsabilidade de: Isabelly Evangelista Gois (Design/Front-end) e Johnathan Wellington Pereira (PO).
 * Sujeito a revisão, aprimoramento ou descarte pelos responsáveis no Módulo 3 (DTCC).
 *
 * US05 — Página de Apoio Gratuita CVV/SUS (RF09, RF10).
 */

declare(strict_types=1);

/**
 * Retorna os canais públicos oficiais e gratuitos de apoio emocional (sem diagnóstico automático).
 *
 * @return array<string, mixed>
 */
function obterCanaisApoioEsboco(): array
{
    return [
        'aviso_escopo' => 'Esta plataforma não realiza diagnóstico médico ou psicológico e não substitui atendimento profissional.',
        'canais' => [
            ['sigla' => 'CVV', 'contato' => '188', 'descricao' => 'Centro de Valorização da Vida — apoio emocional gratuito 24h (ligação ou chat oficial).'],
            ['sigla' => 'SUS / CAPS', 'contato' => '136', 'descricao' => 'Atendimento gratuito na rede pública de saúde (CAPS e UBS).'],
            ['sigla' => 'SAMU', 'contato' => '192', 'descricao' => 'Serviço de Atendimento Móvel de Urgência em situações de emergência.'],
        ],
    ];
}
