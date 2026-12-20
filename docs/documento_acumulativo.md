> **Observação padrão:** Esboço iniciado pelo Johnathan nas férias por tempo livre. Etapa de responsabilidade de **toda a equipe (PO: Johnathan Wellington Pereira; Scrum Master / Back-end: Arthur Miguel Pedrozo Silva; Back-end: Eduardo Nobuyuki Ariga; Design / Front-end: Isabelly Evangelista Gois; UI/UX: Adrielle Maciel de Sena)**, sujeito a revisão, aprimoramento ou descarte pelos responsáveis.

# Documento Acumulativo de Especificação — Diário de Humor (Esboço)

## 1. Identificação do Projeto
- **Curso / Turma:** Técnico em Desenvolvimento de Sistemas (ETEC) — Grupo 05, Turma `TO260015809D2`
- **Orientador:** Prof. José Mendes da Silva Neto
- **Objetivo:** Especificar e preparar a base modular de uma aplicação web responsiva para registro e monitoramento diário de humor alinhada à **ODS 3 (Saúde e Bem-Estar)**, com visualização semanal/mensal, acesso gratuito a canais de apoio (CVV 188 / SUS) e exportação de histórico em PDF.
- **Prazo de execução (pendência de decisão):** O projeto encontra-se em pausa nas férias entre o Módulo 2 (PTCC) e o Módulo 3 (DTCC). Datas de início e entregas de sprint serão definidas exclusivamente quando a equipe retornar no Módulo 3 (estimativa de esforço planejada no backlog: `48 dias` distribuídos em `5 sprints` de `2 semanas`).

## 2. Equipe Completa e Papéis
*(Registro atualizado com os 5 integrantes; a ausência de Eduardo nas entregas iniciais do Módulo 2 decorre de sua entrada no final do módulo e fica registrada como histórico, não como erro retroativo.)*

| Integrante | Papel Principal | Responsabilidade no Esboço / Módulo 3 |
| :--- | :--- | :--- |
| **Arthur Miguel Pedrozo Silva** | Scrum Master · Back-end | Dono do repositório, back-end (`US01`–`US04`, `US06`), revisão de PR e aprovação de merge na `main` |
| **Johnathan Wellington Pereira** | Product Owner · DevOps · QA | Requisitos, hospedagem/deploy, Página de Apoio/PDF (`US05`–`US06`) e validação por testes |
| **Eduardo Nobuyuki Ariga** | Back-end Developer | Regras de negócio, persistência e endpoints PHP/SQL (`US01`–`US03`) |
| **Isabelly Evangelista Gois** | Design · Front-end | Telas HTML/CSS/JS, Página de Apoio (`US05`), integração visual do dashboard e responsividade |
| **Adrielle Maciel de Sena** | Design · UI/UX | Prototipação de telas, fluxos de usabilidade (`US01`–`US04`) e responsividade |

## 3. Escopo e Fronteiras
- **Incluído no MVP (`US01`–`US06`):** Cadastro/autenticação (`US01`), registro diário de humor na escala `Feliz` | `Neutro` | `Triste` com observação opcional (`US02`), tags opcionais de contexto (`US03`), dashboard semanal/mensal (`US04`), Página de Apoio gratuita com CVV 188 e SUS (`US05`) e exportação do histórico em PDF (`US06`).
- **Explicitamente fora do escopo (MVP):** Diagnóstico médico ou psicológico automático, chat em tempo real com psicólogos e aplicativo móvel nativo (Android/iOS).
- **Stack prevista:** `HTML5`, `CSS3`, `JavaScript`, `PHP` (com validação local via servidor/banco antes de publicação).

## 4. Tratamento Explícito de Classes Fora do Backlog (`Admin`, `Administrador`, `PsicologoParceiro`)
Na modelagem UML da Agenda 5 constam as classes `Admin`, `Administrador` e `PsicologoParceiro`, porém não há história de usuário em `US01`–`US06` que as utilize. Para não manter código ou modelagem silenciosa sem lastro:
- **Decisão proposta no esboço (`DEC-01`):** Declarar `Admin`, `Administrador` e `PsicologoParceiro` como **propostas futuras fora do escopo do MVP** (Módulo 3). Nenhuma rota administrativa ou painel de psicólogo entra na primeira entrega.
- **Alternativa de reabertura:** Caso a equipe decida incluí-las no Módulo 3, será obrigatório criar história específica no backlog (ex.: `US07`) com fluxo de moderação/parceria e avaliação jurídica/LGPD antes de codificar.

## 5. Revisão e Justificativa LGPD (Telefone e Data de Nascimento)
- **Problema identificado:** A obrigatoriedade de telefone e data de nascimento no cadastro de uma aplicação voltada a saúde emocional amplia a coleta de dados pessoais sem necessidade operacional direta para o MVP (`US01`–`US06`).
- **Proposta documentada no esboço (`DEC-02`, base LGPD — Lei nº 13.709/2018, Art. 6º, inciso III — Princípio da Necessidade/Minimização):**
  1. **Telefone:** tornar **opcional** no cadastro (ou remover do MVP), pois autenticação (`US01`) e recuperação básica podem operar via e-mail sem exigir número telefônico.
  2. **Data de nascimento:** tornar **opcional** ou substituir por declaração simples de faixa etária caso a equipe defina restrição de menoridade, evitando armazenar data exata sem finalidade clara.
  3. **Dados sensíveis de saúde/bem-estar:** registros de humor (`US02`) exigem consentimento explícito no cadastro, senha com hash seguro (`password_hash`) e possibilidade de exclusão/exportação pelo titular (`US06`).

## 6. Requisitos Funcionais Numerados (`RF01`–`RF12`)
*(Derivados diretamente de `US01`–`US06` e do Diagrama de Classes UML.)*

| ID | Requisito Funcional | Origem |
| :--- | :--- | :--- |
| `RF01` | Permitir cadastro de conta de `Usuario` com nome, e-mail único e senha (telefone e data de nascimento opcionais conforme revisão LGPD). | `US01` / `Pessoa` |
| `RF02` | Autenticar `Usuario` por e-mail e senha com criação e encerramento seguro de sessão. | `US01` / `Usuario` |
| `RF03` | Permitir ao `Usuario` autenticado criar um `RegistroHumor` selecionando estritamente `Feliz`, `Neutro` ou `Triste`. | `US02` / `RegistroHumor` |
| `RF04` | Permitir inclusão opcional de observação textual curta associada ao `RegistroHumor`. | `US02` / `RegistroHumor` |
| `RF05` | Permitir listar e consultar o histórico próprio de `RegistroHumor` ordenado por data/hora. | `US02` / `Usuario` |
| `RF06` | Permitir associar zero ou mais `TagContexto` (`RegistroTag`) a um `RegistroHumor` (ex.: trabalho, sono, estudo, família). | `US03` / `TagContexto` |
| `RF07` | Permitir filtrar ou agrupar registros do dashboard por período (semanal e mensal) e por `TagContexto`. | `US03`, `US04` |
| `RF08` | Calcular e exibir no dashboard os totais e percentuais por nível de humor (`Feliz`, `Neutro`, `Triste`) na janela semanal e mensal. | `US04` |
| `RF09` | Exibir Página de Apoio gratuita e acessível sem exigir login obrigatório com contatos oficiais do CVV (`188`), SUS/CAPS e SAMU (`192`). | `US05` |
| `RF10` | Garantir avisos claros de que a plataforma não substitui acompanhamento médico/psicológico e não realiza diagnóstico automático. | `US05` / Escopo |
| `RF11` | Permitir exportar o histórico filtrado do `Usuario` para documento formatado pronto para geração/impressão em PDF. | `US06` |
| `RF12` | Garantir isolamento de dados entre usuários: cada `Usuario` acessa e exporta apenas seus próprios registros. | `US01`–`US06` |

## 7. Requisitos Não-Funcionais Numerados (`RNF01`–`RNF10`)

| ID | Categoria | Requisito Não-Funcional |
| :--- | :--- | :--- |
| `RNF01` | Segurança | Armazenar senhas exclusivamente com hash criptográfico (`password_hash` / `bcrypt` ou `argon2`), nunca em texto plano. |
| `RNF02` | Segurança | Proteger todas as saídas HTML contra XSS usando escape contextual (`htmlspecialchars`) e consultas SQL com prepared statements. |
| `RNF03` | Privacidade (LGPD) | Aplicar minimização de dados no cadastro (telefone/data de nascimento opcionais) e exibir termo claro de finalidade antes da coleta. |
| `RNF04` | Responsividade | Adaptar todas as telas (`US01`–`US06`) para mobile (`>= 360px`) e desktop (`>= 1024px`) sem overflow horizontal. |
| `RNF05` | Acessibilidade | Garantir contraste adequado, navegação por teclado, rótulos `label`/`aria-label` nos controles de humor e textos legíveis. |
| `RNF06` | Usabilidade | Permitir concluir um registro diário de humor (`US02`) em no máximo 3 interações após o login. |
| `RNF07` | Confiabilidade | Validar entradas no cliente e obrigatoriamente no servidor PHP, retornando mensagens claras sem expor stack traces. |
| `RNF08` | Desempenho | Carregar o dashboard semanal/mensal e a Página de Apoio em menos de 2 segundos em ambiente local/web padrão. |
| `RNF09` | Manutenibilidade | Separar responsabilidades por módulo (`src/us01_*` a `src/us06_*`) com funções pequenas e sem credenciais hardcoded. |
| `RNF10` | Testabilidade | Manter suíte de testes automatizados cobrindo as regras de negócio de `US01`–`US06` executável via CLI. |

## 8. Backlog e Sequência de Sprints (Sem Datas Inventadas)

| Sprint | Duração Estimada | Histórias | Responsáveis Previstos |
| :--- | :--- | :--- | :--- |
| Sprint 1 | 2 semanas (`10d`) | `US01` — Cadastro e Login | Back-end: Arthur + Eduardo · Telas/UI: Isabelly/Adrielle · Hospedagem/Testes: Johnathan |
| Sprint 2 | 2 semanas (`10d`) | `US02` — Registro de Humor | Back-end: Arthur + Eduardo · Front/Tela: Isabelly/Adrielle · Testes: Johnathan |
| Sprint 3 | 2 semanas (`14d` total) | `US03` — Tags (`7d`) + `US05` — Apoio (`7d`) | `US03`: Arthur + Eduardo · `US05`: Isabelly + Adrielle · Contatos/Testes: Johnathan |
| Sprint 4 | 2 semanas (`10d`) | `US04` — Dashboard Semanal/Mensal | Telas/Front: Adrielle + Isabelly · Dados: Arthur · Testes: Johnathan |
| Sprint 5 | 2 semanas (`4d` + polimento) | `US06` — Exportação PDF + Responsividade | Exportação: Arthur + Johnathan · Responsividade: Isabelly + Adrielle |
