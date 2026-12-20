> **Observação padrão:** Esboço iniciado pelo Johnathan nas férias por tempo livre. Etapa de responsabilidade de **Arthur Miguel Pedrozo Silva (Scrum Master / Back-end) e Johnathan Wellington Pereira (PO / QA)**, sujeito a revisão, aprimoramento ou descarte pelos responsáveis.

# Matriz de Rastreabilidade (`US` → `RF`/`RNF` → `Sprint` → `Tela` → `src/` → `tests/` → `Evidência`)

| História | RF / RNF Cobertos | Sprint | Tela / Componente Previsto | Módulo Esboço (`src/`) | Testes (`tests/run_tests.php`) | Evidência Atual | Revisão |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `US01` — Cadastro e Login | `RF01`, `RF02`, `RF12`, `RNF01`–`RNF03`, `RNF07` | Sprint 1 (`10d`) | Tela de Cadastro e Login | `src/us01_auth/auth_service.php` | `test_us01_auth()` | Especificação + esboço PHP + testes CLI | Arthur, Eduardo, Isabelly, Adrielle |
| `US02` — Registro de Humor | `RF03`, `RF04`, `RF05`, `RF12`, `RNF06`, `RNF07` | Sprint 2 (`10d`) | Tela de Registro Diário + Histórico | `src/us02_registro_humor/mood_entry.php` | `test_us02_mood_entry()` | Especificação + esboço PHP + testes CLI | Arthur, Eduardo, Isabelly, Adrielle |
| `US03` — Tags de Contexto | `RF06`, `RF07`, `RNF07` | Sprint 3 (`7d`) | Seletor/Filtro de Tags no Registro | `src/us03_tags/tag_service.php` | `test_us03_tags()` | Especificação + esboço PHP + testes CLI | Arthur, Eduardo |
| `US04` — Dashboard | `RF07`, `RF08`, `RF12`, `RNF04`, `RNF08` | Sprint 4 (`10d`) | Dashboard Semanal e Mensal | `src/us04_dashboard/dashboard_aggregator.php` | `test_us04_dashboard()` | Especificação + esboço PHP + testes CLI | Adrielle, Isabelly, Arthur |
| `US05` — Página de Apoio | `RF09`, `RF10`, `RNF04`, `RNF05`, `RNF08` | Sprint 3 (`7d`) | Página Pública CVV 188 / SUS | `src/us05_apoio/support_resources.php` | `test_us05_support()` | Especificação + esboço PHP + testes CLI | Isabelly, Adrielle, Johnathan |
| `US06` — Exportação PDF | `RF11`, `RF12`, `RNF02`, `RNF09` | Sprint 5 (`4d`) | Relatório Exportável para PDF | `src/us06_export_pdf/report_formatter.php` | `test_us06_export()` | Especificação + esboço PHP + testes CLI | Arthur, Johnathan |
