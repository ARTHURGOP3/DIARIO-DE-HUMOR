> **Observação padrão:** Esboço iniciado pelo Johnathan nas férias por tempo livre. Etapa de responsabilidade de **Arthur Miguel Pedrozo Silva (Scrum Master), Eduardo Nobuyuki Ariga (Back-end), Isabelly Evangelista Gois (Design / Front-end) e Adrielle Maciel de Sena (UI/UX)**, sujeito a revisão, aprimoramento ou descarte pelos responsáveis.

# Guia de Revisão do Esboço (Por Integrante)

Este esboço vive isolado na branch `esboco/johnathan-ferias`. **A branch `main` não é alterada sem revisão e aprovação do Arthur (dono do repositório).**

## 1. Como revisar sua parte
| Integrante | Arquivos para Revisar | O que validar / decidir |
| :--- | :--- | :--- |
| **Arthur Miguel** (Scrum Master / Back-end) | `docs/documento_acumulativo.md`, `docs/decisoes_tecnicas.md`, `src/us01_*`..`us06_*`, `tests/run_tests.php` | Validar `DEC-01` (classes fora do MVP), `DEC-02` (LGPD), estrutura `src/`/`tests/`, decidir merge na `main` e corrigir a descrição *About* do repo (`"Johanathan"` → `"Johnathan"` e inclusão de Eduardo — `IMP11`). |
| **Eduardo Nobuyuki** (Back-end) | `docs/documento_acumulativo.md` (equipe e `RF`/`RNF`), `src/us01_*`..`us03_*` | Confirmar papéis de back-end, modelagem de `Usuario`, `RegistroHumor` e `TagContexto`, e apontar ajustes ou inclusões no GitHub. |
| **Isabelly Evangelista** (Design / Front-end) | `docs/matriz_rastreabilidade.md`, `src/us04_dashboard/`, `src/us05_apoio/` | Validar se os contratos de dados do dashboard (`US04`) e Página de Apoio (`US05`) atendem às telas e à responsividade. |
| **Adrielle Maciel** (UI/UX) | `docs/trello_sync_plan.md`, `docs/impedimentos.md`, `docs/pesquisa_empirica_dtcc.md` | Conferir divergências do quadro Trello (Sprint 5 / Agenda 08), fluxos de usabilidade (`RNF06`) e perguntas da pesquisa empírica. |

## 2. Regra de Pull Request e Merge
1. Nenhuma alteração do esboço entra em `main` por push direto.
2. No início do Módulo 3, a equipe revisa `docs/`, `src/` e `tests/` e decide item a item o que **aprovar**, **alterar** ou **descartar**.
3. Somente após `php tests/run_tests.php` passar 100% e o Arthur aprovar o Pull Request, ocorre o merge na `main`.
