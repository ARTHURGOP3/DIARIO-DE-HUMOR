<div align="center">
  <h1>Diario de Humor</h1>
  <p>
    <em>Emotional Monitoring &amp; Therapeutic Support Web Platform — Capstone Spec (ETEC · PTCC)</em><br>
    <em>Plataforma Web de Monitoramento Emocional e Apoio Terapêutico — Especificação de TCC (ETEC · PTCC)</em>
  </p>
  <p>
    <a href="https://developer.mozilla.org/docs/Web/HTML"><img src="https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white" alt="HTML5" /></a>
    <a href="https://developer.mozilla.org/docs/Web/CSS"><img src="https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white" alt="CSS3" /></a>
    <a href="https://developer.mozilla.org/docs/Web/JavaScript"><img src="https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" alt="JavaScript" /></a>
    <a href="https://www.php.net/docs.php"><img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP" /></a>
    <a href="https://www.markdownguide.org/"><img src="https://img.shields.io/badge/Markdown-000000?style=for-the-badge&logo=markdown&logoColor=white" alt="Markdown" /></a>
    <a href="https://git-scm.com/doc"><img src="https://img.shields.io/badge/Git-F05032?style=for-the-badge&logo=git&logoColor=white" alt="Git" /></a>
    <a href="https://docs.github.com/"><img src="https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white" alt="GitHub" /></a>
    <a href="https://gemini.google.com/"><img src="https://img.shields.io/badge/Google%20Gemini-8E75B2?style=for-the-badge&logo=googlegemini&logoColor=white" alt="Google Gemini" /></a>
    <a href="https://antigravity.google/"><img src="https://img.shields.io/badge/Antigravity-00B86B?style=for-the-badge&logo=googlegemini&logoColor=white" alt="Antigravity" /></a>
    <a href="https://muse.ai"><img src="https://img.shields.io/badge/Muse-0088FF?style=for-the-badge&labelColor=0B1220&logo=data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgc3Ryb2tlPSIjMDA4OEZGIiBzdHJva2Utd2lkdGg9IjIuNCIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBzdHJva2UtbGluZWpvaW49InJvdW5kIj48cGF0aCBkPSJNMy41IDE4LjVWNi41YzAtMS4yIDEuNC0xLjggMi4zLTFMMTIgMTJsNi4yLTYuNWMuOS0uOCAyLjMtLjIgMi4zIDF2MTIiLz48L3N2Zz4%3D" alt="Muse" /></a>
  </p>
  <p>
    <a href="#english">English</a> | <a href="#portuguese">Português</a>
  </p>
</div>

---

<div id="english"></div>

## Engineering Snapshot

| 01 / Social &amp; Operational Problem | 02 / Applied Engineering &amp; Scrum | 03 / Architecture &amp; Scope |
| :--- | :--- | :--- |
| Lack of simple, accessible daily mood tracking tools and quick emergency mental-health support (aligned with UN SDG 3, CVV 188, and SUS). | Collaborative 5-member **ETEC · PTCC** capstone applying Scrum roles, sprint dependency mapping, UML class modeling, and risk mitigation. | Web-only responsive MVP with `6` core User Stories (`US01`–`US06`), strict excluded-scope boundaries, and UML domain model. |

## Problem &amp; Applied Theory

> Grounded in **ETEC · Capstone Planning (PTCC)**, **Diário de Humor** specifies an accessible, responsive web application for daily mood logging (`Feliz`, `Neutro`, `Triste`), optional context tags, weekly/monthly dashboards, PDF history export, and a free **Support Page** featuring emergency contacts (CVV 188 and SUS). Rather than jumping straight into unverified code, the team formalized sprint dependencies, use-case relationships (`<<include>>` / `<<extend>>`), and UML inheritance hierarchies first.

## Sprint Dependency Flow

```mermaid
flowchart LR
    US01["US01: Auth &amp; Login"] --> US02["US02: Mood Logging"]
    US02 --> US03["US03: Context Tags"]
    US02 & US03 --> US04["US04: Weekly/Monthly Dashboard"]
    US02 --> US06["US06: PDF History Export"]
    Support["Support Page (CVV 188 / SUS)"]
```

<details>
<summary><strong>Tech X-Ray — UML Domain Class Diagram (Mermaid)</strong></summary>

```mermaid
classDiagram
    class Pessoa {
        +id: int
        +nome: String
        +email: String
    }
    class Usuario {
        +autenticar() boolean
        +registrarHumor() RegistroHumor
        +consultarRegistro() RegistroHumor
    }
    class Admin {
        +nivelAcesso: int
        +validarPermissao() boolean
        +consultarDadosAdministrativos() void
    }
    class Administrador {
        +gerenciarUsuarios() void
    }
    class PsicologoParceiro
    class RegistroHumor {
        +nivelHumor: Feliz | Neutro | Triste
        +observacao: String?
    }
    class TagContexto {
        +idTag: int
        +nomeTag: String
        +categoria: String
    }
    class RegistroTag
    Pessoa <|-- Usuario
    Pessoa <|-- Admin
    Admin <|-- Administrador
    Usuario "1" --> "*" RegistroHumor : creates
    RegistroHumor "1" --> "*" RegistroTag
    TagContexto "1" --> "*" RegistroTag
```

</details>

## Defined Scope &amp; Boundaries

| Aspect | Specification (from Official Delivered PTCC Docs) |
| :--- | :--- |
| **Core Features** | Account auth (`US01`), daily mood logging (`US02`), optional context tags (`US03`), dashboard (`US04`), Support Page (`US05`), PDF export (`US06`) |
| **Mood Scale** | Strictly `Feliz`, `Neutro`, or `Triste` (optional text note) |
| **Excluded Scope** | No automated medical/psychological diagnoses, no real-time chat with psychologists, and no native Android/iOS mobile app in MVP |
| **Planned Stack** | `HTML5`, `CSS3`, `JavaScript`, `PHP` |

> [!NOTE]
> **Current Phase:** This repository currently holds the official **Module 2 (PTCC)** planning and UML specification. Application source code and tests will be added when **Module 3** implementation begins.

<br/><hr/><br/>

<div id="portuguese"></div>

## Resumo de Engenharia

| 01 / Problema Social e Operacional | 02 / Engenharia Aplicada e Scrum | 03 / Arquitetura e Escopo |
| :--- | :--- | :--- |
| Falta de ferramentas simples e acessíveis para monitoramento emocional diário e acesso rápido a apoio emergencial (ODS 3, CVV 188 e SUS). | TCC colaborativo de 5 integrantes (**ETEC · PTCC**) aplicando papéis Scrum, dependências entre sprints, modelagem UML e gestão de riscos. | MVP Web responsivo com `6` Histórias de Usuário (`US01`–`US06`), fronteiras explícitas de escopo excluído e modelo UML de domínio. |

## Problema Real e Base Teórica

> Baseado no **ETEC · Planejamento de TCC (PTCC)**, o **Diário de Humor** especifica uma plataforma web acessível e responsiva para registro diário de humor (`Feliz`, `Neutro`, `Triste`), tags opcionais de contexto, dashboard semanal/mensal, exportação de histórico em PDF e uma **Página de Apoio** gratuita com contatos de emergência (CVV 188 e SUS). Antes da codificação, a equipe formalizou dependências técnicas, casos de uso (`<<include>>` / `<<extend>>`) e hierarquia UML de classes.

## Fluxo de Dependências entre Sprints

```mermaid
flowchart LR
    US01["US01: Cadastro e Login"] --> US02["US02: Registro de Humor"]
    US02 --> US03["US03: Tags de Contexto"]
    US02 & US03 --> US04["US04: Dashboard Semanal/Mensal"]
    US02 --> US06["US06: Exportação em PDF"]
    Support["Página de Apoio (CVV 188 / SUS)"]
```

<details>
<summary><strong>Raio-X Técnico — Diagrama de Classes UML (Mermaid)</strong></summary>

```mermaid
classDiagram
    class Pessoa {
        +id: int
        +nome: String
        +email: String
    }
    class Usuario {
        +autenticar() boolean
        +registrarHumor() RegistroHumor
        +consultarRegistro() RegistroHumor
    }
    class Admin {
        +nivelAcesso: int
        +validarPermissao() boolean
        +consultarDadosAdministrativos() void
    }
    class Administrador {
        +gerenciarUsuarios() void
    }
    class PsicologoParceiro
    class RegistroHumor {
        +nivelHumor: Feliz | Neutro | Triste
        +observacao: String?
    }
    class TagContexto {
        +idTag: int
        +nomeTag: String
        +categoria: String
    }
    class RegistroTag
    Pessoa <|-- Usuario
    Pessoa <|-- Admin
    Admin <|-- Administrador
    Usuario "1" --> "*" RegistroHumor : registra
    RegistroHumor "1" --> "*" RegistroTag
    TagContexto "1" --> "*" RegistroTag
```

</details>

## Escopo Definido e Fronteiras

| Aspecto | Especificação (Documentos Oficiais Entregues no PTCC) |
| :--- | :--- |
| **Funcionalidades MVP** | Cadastro/Login (`US01`), registro de humor (`US02`), tags opcionais (`US03`), dashboard (`US04`), Página de Apoio (`US05`), exportação PDF (`US06`) |
| **Escala de Humor** | Estritamente `Feliz`, `Neutro` ou `Triste` (observação textual opcional) |
| **Escopo Excluído** | Não emite diagnósticos médicos/psicológicos automáticos, não possui chat em tempo real com psicólogos e não contempla app nativo Android/iOS no MVP |
| **Stack Prevista** | `HTML5`, `CSS3`, `JavaScript`, `PHP` |

> [!NOTE]
> **Fase Atual:** Este repositório reúne atualmente a especificação oficial de planejamento e modelagem UML entregue no **Módulo 2 (PTCC)**. O código-fonte e os testes serão adicionados quando a implementação iniciar no **Módulo 3**.

<br/><hr/><br/>

## Team &amp; Contributors / Equipe &amp; Colaboradores

| Member / Integrante | Role / Papel (PTCC) | GitHub |
| :--- | :--- | :--- |
| **Arthur Miguel Pedrozo Silva** | Scrum Master · Back-end Developer | [@ARTHURGOP3](https://github.com/ARTHURGOP3) |
| **Johnathan Wellington Pereira** | Product Owner · DevOps · QA / Test Analyst | [@JohnathanWellPer](https://github.com/JohnathanWellPer) |
| **Isabelly Evangelista Gois** | Designer · Front-end Developer | [@evangelistaisabellygois](https://github.com/evangelistaisabellygois) |
| **Adrielle Maciel de Sena** | Designer · UI/UX | [@devdeligrapes](https://github.com/devdeligrapes) |
| **Eduardo Nobuyuki Ariga** | Back-end Developer | *GitHub: to be added / a adicionar* |
