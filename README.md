# Ranking SICONFI — Vitrine de Arquitetura (SaaS Multi-Tenant)

> **Nota de Propriedade Intelectual:** Este repositório é uma **vitrine pública demonstrativa** contendo apenas um recorte sanitizado do motor de validação **Configuration-Driven Development (CDD)** e a documentação de arquitetura da plataforma comercial **Ranking SICONFI**. O código completo do SaaS (multi-tenancy, conectores de ingestão, catálogo integral de regras, APIs e frontend) permanece em repositório privado.

---

## Visão Geral da Plataforma

O **Ranking SICONFI** é uma plataforma SaaS agnóstica a ERP para auditoria preventiva (Pré-Envio) e monitoramento oficial (Pós-Envio) das 4 Dimensões do Ranking da Qualidade da Informação Contábil e Fiscal da Secretaria do Tesouro Nacional (STN):

1. **Dimensão I — Gestão da Informação:** estrutura da MSC, atributos obrigatórios (ICs `PO`, `FP`, `FR`, `CO`, `NR`, `ND`, `FS`), encerramento da MSC 13 e tempestividade de homologação.
2. **Dimensão II — Informações Contábeis:** consistência de natureza PCASP (`D`, `C`, `C/D`) respeitando contas retificadoras, relações entre ativo e redutora e igualdade DDR `7.2.1 = 8.2.1`.
3. **Dimensão III — Informações Fiscais:** batimentos MSC × RREO e RGF conforme porte e periodicidade do ente.
4. **Dimensão IV — Cruzamento Contábil × Fiscal:** batimentos MSC × DCA, cobertura institucional da DCA e auditoria de edições manuais pós-MSC.

---

## Arquitetura do Motor CDD (Recorte Exposto)

```mermaid
flowchart LR
    Regra["Regra JSON (CDD)"] --> Motor["Motor de Regras"]
    Contexto["ContextoValidacaoSiconfi (readonly)"] --> Motor
    Motor --> Contrato["AvaliadorRegraSiconfiInterface"]
    Contrato --> Abstrato["AvaliadorAbstratoSiconfi"]
    Abstrato --> Natureza["AvaliadorSaldoNatureza"]
    Natureza --> Resultado["ResultadoRegraSiconfi (readonly)"]
```

### Destaques Técnicos da Plataforma Completa
- **Backend:** PHP 8.2+, Laravel 11, PostgreSQL 16 (colunas `tsvector` geradas + índices `GIN` e `varchar_pattern_ops`), Laravel Sanctum (`Bearer` + `X-Api-Key` com Rate Limit por plano), Filas assíncronas.
- **Padrões:** Configuration-Driven Development (CDD), Adapter Pattern para ingestão agnóstica (CSV em stream, API ERP JSON, API Pública STN), DTOs imutáveis (`readonly class`).
- **Frontend:** Vue 3 (Composition API `<script setup>`), PrimeVue 4 (Aura), Chart.js, Dark Tátil & Light Mode.

---

## Capturas de Tela

Adicione os prints do dashboard Dark Tátil em `docs/screenshots/` para exibição comercial:
- `docs/screenshots/visao-geral-dark.png` — Visão Geral Executiva (KPIs táteis + Gráficos Bar/Radar/Donut)
- `docs/screenshots/pre-envio-detalhes.png` — Auditoria Pré-Envio e Drawer com busca FTS + Auditoria da Célula
- `docs/screenshots/governanca-cobertura.png` — Cobertura da DCA, Histórico e Edições Pós-MSC

---

## Executando o Recorte de Teste

```bash
phpunit tests/AvaliadorSaldoNaturezaTest.php
```

---

## Licença

Uso restrito à visualização e avaliação técnica. Consulte o arquivo [LICENSE](./LICENSE).
