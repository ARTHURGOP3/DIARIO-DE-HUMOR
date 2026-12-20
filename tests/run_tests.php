<?php
/**
 * Observação padrão: Esboço iniciado pelo Johnathan nas férias por tempo livre.
 * Etapa de responsabilidade de: Johnathan Wellington Pereira (QA / Test Analyst) e Arthur Miguel Pedrozo Silva.
 * Sujeito a revisão, aprimoramento ou descarte pelos responsáveis no Módulo 3 (DTCC).
 *
 * Suíte de testes automatizados por história (US01 a US06).
 */

declare(strict_types=1);

require_once __DIR__ . '/../src/us01_auth/auth_service.php';
require_once __DIR__ . '/../src/us02_registro_humor/mood_entry.php';
require_once __DIR__ . '/../src/us03_tags/tag_service.php';
require_once __DIR__ . '/../src/us04_dashboard/dashboard_aggregator.php';
require_once __DIR__ . '/../src/us05_apoio/support_resources.php';
require_once __DIR__ . '/../src/us06_export_pdf/report_formatter.php';

function assertTrue(bool $cond, string $msg): void
{
    if (!$cond) {
        throw new RuntimeException("Falha no teste: {$msg}");
    }
}

// US01
$u = criarUsuarioEsboco('Ana Silva', 'ANA@EXAMPLE.COM', 'Segura123', true);
assertTrue($u['email'] === 'ana@example.com', 'US01 normaliza e-mail');
assertTrue($u['telefone'] === null, 'US01 telefone opcional por LGPD');
assertTrue(autenticarUsuarioEsboco($u, 'Segura123'), 'US01 autentica senha correta');
assertTrue(!autenticarUsuarioEsboco($u, 'Errada999'), 'US01 rejeita senha incorreta');

// US02
$r1 = criarRegistroHumorEsboco(1, 'Feliz', '  Bom descanso  ', '2026-12-20 09:00:00');
assertTrue($r1['nivel_humor'] === 'Feliz' && $r1['observacao'] === 'Bom descanso', 'US02 cria registro válido');
$erroEscala = false;
try {
    criarRegistroHumorEsboco(1, 'Ansioso');
} catch (InvalidArgumentException $e) {
    $erroEscala = true;
}
assertTrue($erroEscala, 'US02 bloqueia humor fora da escala estrita');

// US03
$tags = normalizarTagsEsboco([' Sono ', 'sono', 'Estudo', '']);
assertTrue($tags === ['sono', 'estudo'], 'US03 normaliza e remove duplicatas');

// US04
$dash = resumirDashboardEsboco([
    ['nivel_humor' => 'Feliz'],
    ['nivel_humor' => 'Feliz'],
    ['nivel_humor' => 'Neutro'],
    ['nivel_humor' => 'Triste'],
]);
assertTrue($dash['total'] === 4 && $dash['percentuais']['Feliz'] === 50.0, 'US04 calcula totais e percentuais');

// US05
$apoio = obterCanaisApoioEsboco();
assertTrue(count($apoio['canais']) === 3 && $apoio['canais'][0]['contato'] === '188', 'US05 inclui CVV 188 e aviso de escopo');

// US06
$html = formatarRelatorioHtmlEsboco('Ana', [['registrado_em' => '2026-12-20', 'nivel_humor' => 'Feliz', 'observacao' => '<script>x</script>']]);
assertTrue(strpos($html, '<script>') === false && strpos($html, '&lt;script&gt;') !== false, 'US06 aplica escape XSS');

echo "ALL_PHP_TESTS_OK: 6/6 historias validadas.\n";
