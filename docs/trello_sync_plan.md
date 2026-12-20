> **Observação padrão:** Esboço iniciado pelo Johnathan nas férias por tempo livre. Etapa de responsabilidade de **Johnathan Wellington Pereira (PO) e Adrielle Maciel de Sena (UI/UX)**, sujeito a revisão, aprimoramento ou descarte pelos responsáveis.

# Plano e Espelho de Sincronização do Trello

> **Bloqueio de acesso direto registrado em `20/12/2026`:** Não há ferramenta MCP, CLI ou credencial de API do Trello conectada ao ambiente local do executor. Por segurança (regra de nunca improvisar credenciais ou bypass), nenhuma alteração foi enviada ao quadro ao vivo por este script; abaixo está o **payload pronto de sincronização** para aplicação manual ou via assistente autorizado no painel do Trello.

## 1. Divergências Conferidas no Quadro ao Vivo (`20/12/2026`)
1. **Cartão "Correções da Agenda 08":** está em `Em andamento` (`2/4` concluídos: títulos descritivos e divisão da Sprint 3), faltando atribuir responsáveis e definir datas (estas só podem ser definidas com a equipe no Módulo 3).
2. **Cartão "Sprint 5":** marcado como concluído pela Adrielle em `09/12` (`4/4` entregas), porém com critério de pronto `0/4`, ainda na lista `Backlog` e sem a Adrielle como membro do cartão. Trata-se de conclusão documental do planejamento, não de código executado.
3. **Cartão "Correções das Agendas 01 e 06":** marcado `2/2` e concluído, mas ainda posicionado na lista `Backlog`.
4. **Cartão "Retrospectiva":** está na lista `Concluído`, porém sem marcação de concluído.
5. **Print da Agenda 08:** ausente em cartões e anexos; itens de tirar print, salvar no Drive e inserir no documento seguem desmarcados.

## 2. Ações Prontas para Aplicar no Trello (Sem Inventar Datas)

```json
{
  "board": "TCC Diário de Humor — Grupo 05",
  "sync_date": "2026-12-20",
  "actions": [
    {
      "card": "Correções da Agenda 08",
      "list": "Em andamento",
      "set_members": ["Johnathan", "Arthur", "Adrielle"],
      "due_date": null,
      "note": "Datas pendentes de combinação com a equipe no início do Módulo 3 (DTCC).",
      "checklist_updates": {
        "Atribuir responsáveis": true,
        "Definir datas com a equipe no Módulo 3": false
      }
    },
    {
      "card": "Sprint 5 — US06 Exportação PDF e Responsividade",
      "move_to_list": "Backlog",
      "add_member": "Adrielle",
      "due_date": null,
      "note": "Conclusão de planejamento documental no Módulo 2; execução de código e critério de pronto 4/4 ocorrem apenas no Módulo 3."
    },
    {
      "card": "Correções das Agendas 01 e 06",
      "move_to_list": "Concluído",
      "mark_complete": true
    },
    {
      "card": "Retrospectiva — PTCC",
      "list": "Concluído",
      "mark_complete": true
    },
    {
      "card": "Esboço Modular de Férias (Branch esboco/johnathan-ferias)",
      "list": "Em andamento",
      "members": ["Johnathan", "Arthur"],
      "due_date": null,
      "attach_link": "https://github.com/ARTHURGOP3/DIARIO-DE-HUMOR/tree/esboco/johnathan-ferias",
      "note": "Esboço iniciado pelo Johnathan nas férias; revisão e aprovação de merge pertencem ao Arthur e à equipe."
    }
  ]
}
```
