> **Observação padrão:** Esboço iniciado pelo Johnathan nas férias por tempo livre. Etapa de responsabilidade de **toda a equipe (Arthur, Eduardo, Isabelly, Adrielle e Johnathan)**, sujeito a revisão, aprimoramento ou descarte pelos responsáveis.

# Registro de Decisões Técnicas e de Escopo (Esboço)

| ID | Data | Decisão / Proposta | Motivo e Evidência | Status |
| :--- | :--- | :--- | :--- | :--- |
| `DEC-01` | 20/12/2026 | Classificar `Admin`, `Administrador` e `PsicologoParceiro` como propostas futuras fora do escopo do MVP. | As classes constavam no Diagrama UML (Agenda 5), mas não possuem história em `US01`–`US06`. Evita código órfão ou escopo oculto. | Proposta em revisão da equipe |
| `DEC-02` | 20/12/2026 | Tornar telefone e data de nascimento opcionais no cadastro (`US01`). | Princípio da necessidade/minimização (LGPD Art. 6º, III): autenticação e registro de humor funcionam com e-mail, reduzindo coleta de dados pessoais. | Proposta em revisão da equipe |
| `DEC-03` | 20/12/2026 | Manter objetivo sem prazo calendário fixo durante as férias e adotar estimativa de esforço (`48d` / `5 sprints`) até retorno no Módulo 3. | Projeto pausado entre PTCC e DTCC; datas reais só devem ser firmadas com toda a equipe no Módulo 3. | Proposta em revisão da equipe |
| `DEC-04` | 20/12/2026 | Estruturar o esboço em branch separada (`esboco/johnathan-ferias`) com `docs/`, `src/us01_*`..`us06_*` e `tests/`. | Preservar `main` intacta como linha oficial da equipe e facilitar revisão modular por história antes de qualquer merge pelo Arthur. | Aplicado na branch |
| `DEC-05` | 20/12/2026 | Desenhar instrumento de pesquisa empírica anônima para o DTCC (`docs/pesquisa_empirica_dtcc.md`). | Seção 4.8 do Plano de Curso exige pesquisa empírica com coleta de dados além da revisão bibliográfica; aplicação depende de aval da equipe e do professor. | Proposta em revisão da equipe |
