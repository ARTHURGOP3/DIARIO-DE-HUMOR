> **Observação padrão:** Esboço iniciado pelo Johnathan nas férias por tempo livre. Etapa de responsabilidade de **toda a equipe (revisão geral: Arthur Miguel Pedrozo Silva — Scrum Master e dono do repositório)**, sujeito a revisão, aprimoramento ou descarte pelo responsável. Nada neste diretório constitui decisão fechada do grupo; prazos de execução serão definidos apenas no retorno da equipe no Módulo 3 (DTCC).

# Esboço Modular de Férias — TCC Diário de Humor

Este diretório reúne a documentação de referência, fechamento de cobranças abertas do Módulo 2 (PTCC) e preparação modular para o **Módulo 3 (DTCC)** do **Grupo 05** (Turma `TO260015809D2`, Prof. José Mendes da Silva Neto), mantendo a branch `main` intacta até revisão e aprovação de merge pelo **Arthur** (Scrum Master e dono do repositório).

## Leitores previstos
- **Integrantes da equipe (leitura direta):** acesso rápido a requisitos, decisões, impedimentos e guia de revisão por papel.
- **Assistentes de IA de qualquer integrante:** contexto autossuficiente com evidências, justificativas e fronteiras explícitas para evitar suposições.

## Índice de `docs/`

| Arquivo | Propósito | Responsável pela revisão |
| :--- | :--- | :--- |
| [`documento_acumulativo.md`](./documento_acumulativo.md) | Escopo, equipe completa (5 membros), backlog `US01`–`US06`, `RF01`–`RF12`, `RNF01`–`RNF10`, classes fora do MVP e justificativa LGPD | Toda a equipe (PO / Scrum Master) |
| [`matriz_rastreabilidade.md`](./matriz_rastreabilidade.md) | Rastreabilidade `US` → `RF`/`RNF` → `Sprint` → `Tela` → `src/` → `tests/` → `Evidência` | Arthur & Johnathan |
| [`decisoes_tecnicas.md`](./decisoes_tecnicas.md) | Registro datado (`20/12/2026`) das decisões e propostas técnicas do esboço | Arthur, Eduardo, Isabelly & Adrielle |
| [`impedimentos.md`](./impedimentos.md) | Registro `IMP01`–`IMP10` com status real pré-execução e mitigação | Arthur (Scrum Master) & equipe |
| [`correcoes_por_agenda.md`](./correcoes_por_agenda.md) | Auditoria objetiva Pedido vs. Entrega das Agendas 1–8 e fechamento de pendências | Johnathan & Arthur |
| [`pesquisa_empirica_dtcc.md`](./pesquisa_empirica_dtcc.md) | Desenho da pesquisa empírica obrigatória (Plano de Curso, seção 4.8) para o DTCC | Equipe & Prof. José Mendes |
| [`guia_revisao.md`](./guia_revisao.md) | Passo a passo para cada integrante revisar, aprovar ou descartar etapas do esboço | Arthur, Eduardo, Isabelly & Adrielle |
| [`trello_sync_plan.md`](./trello_sync_plan.md) | Espelho e payload pronto de sincronização do quadro Trello (divergências Agenda 08 e Sprint 5) | Johnathan & Adrielle |
| [`changelog_esboco.md`](./changelog_esboco.md) | Histórico datado das entregas do esboço na branch | Johnathan |

## Código e testes de esboço (`src/` e `tests/`)
- `src/us01_auth/` → `US01` (Cadastro e Login)
- `src/us02_registro_humor/` → `US02` (Registro de Humor)
- `src/us03_tags/` → `US03` (Tags de Contexto)
- `src/us04_dashboard/` → `US04` (Dashboard Semanal/Mensal)
- `src/us05_apoio/` → `US05` (Página de Apoio CVV/SUS)
- `src/us06_export_pdf/` → `US06` (Exportação em PDF)
- `tests/run_tests.php` → Suíte executável por história (`US01`–`US06`)
