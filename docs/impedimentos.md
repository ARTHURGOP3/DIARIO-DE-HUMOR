> **Observação padrão:** Esboço iniciado pelo Johnathan nas férias por tempo livre. Etapa de responsabilidade de **Arthur Miguel Pedrozo Silva (Scrum Master) e toda a equipe**, sujeito a revisão, aprimoramento ou descarte pelos responsáveis.

# Registro de Impedimentos (`IMP01`–`IMP10`)

> **Nota de fidelidade:** Os itens `IMP01`–`IMP10` vieram do plano de ação da Agenda 7 (planejamento pré-execução). Nenhuma Daily Scrum foi registrada com data nas férias; todos permanecem em status **Previsto** ou **Em acompanhamento** até a execução do Módulo 3.

| ID | Impedimento Previsto | Impacto | Responsável | Mitigação / Plano de Ação | Status Real (`20/12/2026`) |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `IMP01` | Divergência de ambiente local (PHP/MySQL/XAMPP) entre integrantes | Médio | Arthur & Johnathan | Padronizar versão PHP e script SQL idempotente de criação de tabelas antes da Sprint 1. | Previsto |
| `IMP02` | Ausência de requisitos formais (`RF`/`RNF`) e classes sem história no backlog | Alto | Johnathan & Arthur | `RF01`–`RF12` e `RNF01`–`RNF10` fechados no esboço; classes extras declaradas fora do MVP (`DEC-01`). | Mitigado no esboço (aguarda aval) |
| `IMP03` | Coleta excessiva de dados pessoais (telefone/data de nascimento) frente à LGPD | Alto | Johnathan & Eduardo | Proposta `DEC-02` tornando telefone e data de nascimento opcionais no MVP. | Mitigado no esboço (aguarda aval) |
| `IMP04` | Desalinhamento entre quadro Trello e entregas documentais (Agenda 08 / Sprint 5) | Médio | Adrielle & Johnathan | Quadro atualizado ao vivo em `20/12/2026` (Agendas 01/06 em `Concluído`, Retrospectiva marcada, responsáveis atribuídos); espelho em `docs/trello_sync_plan.md`. | Mitigado ao vivo em 20/12/2026 (aguarda datas no Módulo 3) |
| `IMP05` | Falta de instrumento da pesquisa empírica obrigatória para o DTCC | Alto | Equipe | Esboço de pesquisa desenhado em `docs/pesquisa_empirica_dtcc.md` para aprovação no Módulo 3. | Mitigado no esboço (aguarda aval) |
| `IMP06` | Dificuldade de integração front-end/back-end entre telas (`HTML/CSS/JS`) e handlers `PHP` | Médio | Isabelly & Arthur | Definir contratos simples de entrada/saída por história (`src/us01_*`..`us06_*`). | Previsto |
| `IMP07` | Quebra de responsividade em telas pequenas (`mobile`) no dashboard e formulários | Médio | Isabelly & Adrielle | Validar layout em `360px`+ antes do fechamento de cada sprint. | Previsto |
| `IMP08` | Falha na geração ou formatação de exportação PDF (`US06`) | Médio | Arthur & Johnathan | Preparar formatter HTML/texto limpo desacoplado da biblioteca PDF escolhida. | Previsto |
| `IMP09` | Falta de verificação automatizada antes de merges na `main` | Médio | Johnathan & Arthur | Executar `php tests/run_tests.php` como critério mínimo antes de abrir PR. | Mitigado no esboço (aguarda aval) |
| `IMP10` | Sobrecarga ou conflito de agenda acadêmica durante o Módulo 3 | Médio | Toda a equipe | Manter sprints curtas de 2 semanas com metas explícitas e revisão semanal. | Previsto |
| `IMP11` | Descrição *About* do repositório `ARTHURGOP3/DIARIO-DE-HUMOR` com grafia incorreta (`"Johanathan"`) e omissão de Eduardo | Baixo | Arthur Miguel Pedrozo Silva (dono do repo) | Corrigir a descrição *About* diretamente nas configurações do GitHub quando Arthur revisar o repositório (sem alteração remota simulada pela branch). | Pendente (aguarda ação do Arthur) |
