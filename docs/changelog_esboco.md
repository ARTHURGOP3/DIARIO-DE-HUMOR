> **Observação padrão:** Esboço iniciado pelo Johnathan nas férias por tempo livre. Etapa de responsabilidade de **Johnathan Wellington Pereira (PO / QA)**, sujeito a revisão, aprimoramento ou descarte pela equipe.

# Changelog do Esboço (`esboco/johnathan-ferias`)

## `20/12/2026` (botão do Muse no `README.md`)
- Adicionado o botão do **Muse** na linha de ferramentas do `README.md` da branch `esboco/johnathan-ferias` (clicável para `https://muse.ai`, `style=for-the-badge`, `#0088FF`, SVG próprio em traço contínuo `"M"` sem ativo oficial da Meta).

## `20/12/2026` (auditoria nominal e pendência *About*)
- Auditoria de nomes, papéis e grafia nos `18` arquivos da branch (`README.md`, `docs/`, `src/`, `tests/`): `0` erros internos de grafia; todos os `5` integrantes e o orientador padronizados.
- Registrado `IMP11` em `docs/impedimentos.md` e nota em `docs/guia_revisao.md` para correção da descrição *About* de `ARTHURGOP3/DIARIO-DE-HUMOR` pelo Arthur (grafia `"Johanathan"` e omissão de Eduardo; sem edição remota simulada).

## `20/12/2026` (alinhamento pós-Trello ao vivo)
- Invalidado o payload JSON anterior em `docs/trello_sync_plan.md` com aviso explícito de **NÃO APLICAR** após atualização ao vivo do quadro Trello pelo Muse (Agendas 01 e 06 em `Concluído`, Retrospectiva marcada, responsáveis atribuídos) e pasta `Esboço de férias` com log no Drive.
- Atualizado `IMP04` em `docs/impedimentos.md` para `Mitigado ao vivo em 20/12/2026 (aguarda datas no Módulo 3)`.
- Mantidos intactos `src/`, `tests/run_tests.php` (`6/6` verdes) e a branch `main` (`f93d356`).

## `20/12/2026`
- Criação da branch isolada `esboco/johnathan-ferias` a partir de `main` (`f93d356`), mantendo `main` intacta.
- Fechamento das cobranças abertas de documentação em `docs/`:
  - `documento_acumulativo.md` com `RF01`–`RF12`, `RNF01`–`RNF10`, equipe completa com Eduardo, tratamento de `Admin`/`Administrador`/`PsicologoParceiro` (`DEC-01`) e revisão LGPD de telefone/data de nascimento (`DEC-02`).
  - `matriz_rastreabilidade.md`, `decisoes_tecnicas.md`, `impedimentos.md`, `correcoes_por_agenda.md`, `pesquisa_empirica_dtcc.md`, `guia_revisao.md` e `trello_sync_plan.md`.
- Criação do esboço modular em `src/us01_auth/` a `src/us06_export_pdf/` com suíte executável `tests/run_tests.php`.
