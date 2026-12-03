# Auditoria Completa + Plano de Modernização — Clínica Djenda

**Projeto:** Sistema de gestão clínica odontológica (Laravel)  
**Marca na UI:** Djenda · **Empresa no dump:** Clínica Djenda  
**Resíduos de branding:** `floridente` (`.env.example`), imagem `Floridente.jpg` em faturação  
**Data da auditoria:** 2 de dezembro de 2026 (America/New_York)  
**Branch base:** `main` (`545e25a` — first commit)

---

## 1. Veredicto executivo

O projeto é um **sistema clínico funcional em desenvolvimento**, com módulos reais de pacientes, marcações, consultas odontológicas (anamnese + plano de tratamento por dente), faturação/prestações, receitas médicas, estatísticas e produtividade. A base de domínio está correta para uma clínica dentária angolana.

Porém, **não está pronto para produção em ambiente Linux/cloud**: há inconsistências graves de *case sensitivity*, autorização só visual (`display:none`), SQL injection, stack híbrida Laravel 5.x–10, schema sem migrations/FKs, e UI baseada em AdminLTE 3 genérico (não premium).

| Dimensão | Nota (0–10) | Situação |
|---|---|---|
| Domínio de negócio | 7.5 | Fluxos clínicos e financeiros cobrem o essencial |
| Arquitetura / código | 3.5 | Controllers gordos, models incompletos, naming caótico |
| Segurança | 2.5 | Autorização bypassável + SQL injection |
| Deployabilidade (Linux) | 2.0 | Paths `Layout`/`Login`/`Ficha` quebram em FS case-sensitive |
| Design / UX | 4.0 | AdminLTE padrão, dashboard incompleto, menu incompleto |
| Testes / docs | 1.0 | Só stubs PHPUnit; README genérico Laravel |
| Pronto para produção | **Não** | Bloqueadores críticos abaixo |

---

## 2. O que o sistema é (mapa do produto)

### 2.1 Propósito

Aplicação web interna para a **Clínica Djenda** (odontologia), cobrindo:

1. Cadastro de pacientes e funcionários  
2. Agendamento (marcações) por médico  
3. Atendimento clínico (consulta + anamnese + plano de tratamento odontológico)  
4. Tesouraria (fatura, proforma, pagamento completo/prestação, dívidas)  
5. Receitas médicas (PDF)  
6. Relatórios: contabilidade, estatísticas, produtividade médica  
7. Administração de utilizadores e dados da clínica (“Sobre”)

### 2.2 Stack atual

| Camada | Tecnologia | Observação |
|---|---|---|
| Backend | PHP ^8.2 + Laravel **10.43** (`composer.lock`) | Código ainda no estilo Laravel 5/6 |
| PDF | `barryvdh/laravel-dompdf` ^2.2 | Também há `public/composer.json` antigo (lixo) |
| Frontend build | Laravel Mix 4 + Vue **2** + Bootstrap **4** + jQuery | Pipeline npm legado; pouco usado |
| UI real | **AdminLTE 3** estático em `public/dist` + `public/plugins` | Fonte da verdade visual |
| BD | MySQL/MariaDB — dump `sql/testando.sql` | DB name no dump: `testando`; no `.env.example`: `floridente` |
| Auth | Session + `Auth::attempt` custom (não Breeze/Jetstream) | Model `App\User` |
| IDE vestígios | NetBeans (`nbproject/`) | Projeto desenvolvido provavelmente em Windows |

### 2.3 Módulos e rotas principais

Todas as rotas de negócio estão em `routes/web.php` sob `middleware('auth')`, exceto login/logout.

| Módulo | Rotas | Controller | Views |
|---|---|---|---|
| Home / Login | `/`, `/login`, `/login/do`, `/logout` | `HomeController` | `pages/home`, `pages/Login` |
| Pacientes | `resource paciente` + search | `pacienteController` | `pages/pacientes/*` |
| Marcações | `resource marcacao` + search | `MarcacaoController` | `pages/marcacao/*` |
| Consultas | `resource consulta` + procedimentos | `consultaController` | `pages/consulta/*` |
| Faturação | `resource facturacao` + proforma/liquidar | `facturacaoController` | `pages/facturacao/*` |
| Ficha clínica | `resource ficha` | `fichaController` | `pages/Ficha/*` |
| Serviços | `resource servico` | `servicoController` | `pages/servicos/*` |
| Funcionários | `resource funcionario` | `funcionarioController` | `pages/funcionario/*` |
| Utilizadores | `resource user` | `UserController` | `pages/users/*` |
| Receitas | `resource receita` + imprimir | `ReceitaController` | `pages/receita/*` |
| Médicos / Agenda | `resource medicos` + `/agenda/{id?}` | `MedicosController` | `pages/medico/*` |
| Contabilidade | `resource contabilidade` + get/search | `contabilidadeController` | `pages/contabilidade/*` |
| Estatística / Produtividade / Dívidas / Fin | resources | Controllers dedicados | views correspondentes |
| Sobre / Empresa | `resource sobre` | `sobreController` | `pages/sobre/*` |
| Cartão | `/cartao` (view only) | — | rota aponta para `pages.cartao.cartao` (**view inexistente**) |

API (`routes/api.php`): apenas stub `/api/user` — **não há API real**.

### 2.4 Perfis (campo `permition` — typo de “permission”)

Valores usados: `Admin`, `Medico`, `Recepcao`.

Controlo atual: **esconder itens do menu com CSS `display:none`** em `layout/homeLayout.blade.php`. Qualquer utilizador autenticado pode aceder às URLs diretamente. Isto **não é autorização**.

---

## 3. Modelo de dados

### 3.1 Tabelas no dump (`sql/testando.sql`)

| Tabela | Função | Problemas |
|---|---|---|
| `pacientes` | Cadastro clínico | Sem soft delete; NIF unique só na FormRequest |
| `funcionarios` | Staff + perfil (`permition`) | Tipagem mista; `funcao` vs `permition` redundantes |
| `users` | Login (email/password + `id_funcionario`) | Sem FK; orfãos possíveis no dump |
| `marcacao` | Agendamento | `status` 0/1 (e às vezes 2 na ficha); sem unique (paciente+data+hora) |
| `consultas` | Prontuário / anamnese | Engine **MyISAM**; `id_funcionario` muitas vezes NULL; campo `medico` texto livre |
| `servicos` | Catálogo de procedimentos | OK |
| `servico_consulta` | Itens do plano/atendimento | Dualidade com `planejamento_tratamento` |
| `pagamento` | Caixa / prestações | Lógica de acumulação frágil |
| `receitas` | Prescrições | `paciente_nome` texto (não FK); `id_funcionario` usado no código mas **não está no schema do dump** |
| `sobre` | Dados da clínica | 1 registo: Clínica Djenda |
| `configuracoes_sistema` | Formato fatura A4/POS80 | Pouco usado |
| `planejamento_tratamento` | Plano por dente | **Sem uso aparente no código atual** |
| `procedimentos_realizados` | Execução do plano | **Sem uso aparente no código atual** |

**Sem FOREIGN KEYs** no dump — só PRIMARY KEY e alguns KEY.  
**Engines mistos:** InnoDB e MyISAM.  
**Charsets mistos:** `utf8mb4` e `latin1`.  
**Migrations Laravel:** só `users` e `password_resets` — o resto vive só no dump SQL.

### 3.2 Models Eloquent (`app/*.php`)

| Model | Estado |
|---|---|
| `Paciente`, `Funcionario`, `Marcacao`, `Consultas`, `Servico`, `Sobre`, `Receita`, `ConfiguracaoSistema` | Usáveis, mas relações incompletas |
| `Servico_Consulta` | Fillable parcial |
| `Factura`, `Pagamento`, `Empresa`, `Cargo` | **Vazios / quebrados** (`Cargo` aponta para tabela `cargos` inexistente) |
| `Ficha` | Alias estranho sobre `pacientes` |
| `App\Models\User` | **Não existe** — `HomeController` importa este namespace errado |
| `App\User` | Existe e é o configurado em `config/auth.php` |

---

## 4. Fluxos de negócio (como funciona hoje)

```
Paciente → Marcação (médico + data/hora)
                ↓
         Lista de Consultas do dia (status marcação = 0)
                ↓
         Atendimento (anamnese + plano JSON → servico_consulta)
                ↓
         Marcação status 0 ou 1 (finalizar)
                ↓
         Tesouraria → Pagamento (Completo / Prestação)
                ↓
         Dívidas / Liquidação / PDF fatura & proforma
```

Paralelos: Receita médica (PDF térmico), Agenda do médico, Contabilidade por período, Produtividade/% comissão (hardcoded 20%).

---

## 5. Achados críticos (bloqueadores)

### P0 — Impedem subir / usar bem em Linux

1. **Case sensitivity de views**  
   - Pasta real: `resources/views/layout/`  
   - 32 views fazem `@extends('Layout.homeLayout')` (L maiúsculo)  
   - Pasta `pages/Login` vs `view('pages.login.login')`  
   - Pasta `pages/Ficha` vs `view('pages.ficha.list')`  
   Em Linux (produção/Docker/cloud) → **View not found**. Em Windows local → “funciona”.

2. **Case sensitivity de Controllers / autoload PSR-4**  
   - Rotas importam `FuncionarioController`, `PacienteController`, `ConsultaController`, etc.  
   - Ficheiros/classes reais: `funcionarioController.php`, `pacienteController.php`, `consultaController.php`…  
   - PSR-4 em Linux exige correspondência exacta do nome do ficheiro.

3. **`HomeController` importa `App\Models\User`** (inexistente). O model correcto é `App\User`. Em vários fluxos o import nem é usado, mas é bomba-relógio / autoload.

4. **Rota `/cartao`** aponta para view inexistente.

5. **Schema incompleto vs código**  
   - `ReceitaController` grava `id_funcionario`, mas o CREATE de `receitas` no dump **não tem essa coluna**.  
   - `MarcacaoController::store` tenta guardar `medico` em `marcacao`, coluna **inexistente** (só `id_funcionario`).

### P0 — Segurança

6. **SQL Injection** em `UserController::store`:
   ```php
   DB::insert("INSERT INTO users (...) VALUES ($id_funcionario, '$email', '$password')");
   ```
   Também em `facturacaoController::edit` com `$id` interpolado em SQL string.

7. **Autorização só no menu (CSS)** — qualquer role autenticada chama URLs de admin/tesouraria/utilizadores.

8. **FormRequests com `authorize(): true`** em tudo — sem checagem de papel.

9. **Sem rate limit no login**; passwords no dump são hashes bcrypt (ok), mas contas de teste reais com emails pessoais estão no repositório.

### P1 — Bugs / inconsistências funcionais

10. Menu **não lista Serviços nem Fichas clínicas** (existem rotas/views).  
11. Dashboard: gráfico “Atividade Semanal” é placeholder.  
12. Controllers resource incompletos (`create`/`store`/`destroy` vazios em faturação, etc.); rotas resource órfãs em Médicos/Receita geram 500 se acedidas.  
13. `PacienteStoreUpdateRequest`: `nif` unique sem ignorar o próprio ID no update → editar paciente falha.  
14. Dados de teste no dump (consultas com queixas “a”, “b”, “c”; múltiplas consultas por mesma marcação).  
15. Dump com **integridade destruída**: ~6/9 users órfãos de funcionário; ~49/64 marcações com paciente ausente; `consultas.id_funcionario` quase sempre NULL/0.  
16. Mistura `PDF` facade antiga vs `Barryvdh\DomPDF\Facade\Pdf`.  
17. `public/composer.json` e `composer.lock` dentro de `public/` — artefacto errado.  
18. Tipografia de permissões inconsistente (`Medico` vs `Médico` em filtros `funcao`).  
19. API inexistente; testes inexistentes de verdade.  
20. `composer.json` tem `database/seeds` (Laravel antigo) em vez de `database/seeders`.  
21. **View `pages.users.edit` inexistente** — `UserController::edit` rebenta.  
22. Model `Pagamento` sem `$table` → Eloquent assume `pagamentos` (errado; real = `pagamento`); fillable vazio.  
23. `estatisticafinController` liga médico por `funcionarios.email = auth email` (join errado); se falhar, **expõe todos os pagamentos**.  
24. `User::search` / `RegisterController` / `UserFactory` ainda usam coluna `name` (inexistente no schema real).  
25. `consultaController::store`: `json_decode(planejamento_final)` sem null-check → risco de crash no foreach.  
26. Layout carrega `demo.js` + `dashboard.js` em **todas** as páginas; sem `@stack('scripts')`; Select2/DataTables/SweetAlert em `public/plugins` mas não ligados (classes `select2` / `id="example1"` mortas).  
27. Form de estatística médica **sem botão submit**; classes Bootstrap 5 misturadas em stack BS4.  
28. Charset misto no dump (`latin1` + `utf8mb4`) e engine predominantemente **MyISAM** (sem FKs possíveis).

---

## 6. Auditoria por camada

### 6.1 Backend

**Pontos positivos**
- FormRequests em pacientes, funcionários, marcações, consultas, serviços, users, sobre.  
- Transacções DB em `consultaController::store`.  
- DomPDF para fatura/proforma/receita.  
- Filtros de data nas listagens (hoje / intervalo / todas).  
- Alguma segregação médico vs admin na ficha e estatística (código, não middleware).

**Pontos negativos**
- Controllers com SQL ad-hoc (`DB::table`) em vez de Eloquent + repositories.  
- Naming caótico (camelCase vs PascalCase); ficheiro ≠ classe em vários controllers (`marcacaoController.php` / `MarcacaoController`).  
- Models sem relações (`Consulta` ↔ `Marcacao` ↔ `Paciente` ↔ `Pagamento`).  
- Lógica financeira concentrada e difícil de auditar (prestações).  
- Kernel/Middleware ainda no formato pré-Laravel 11, com `CheckForMaintenanceMode` legado.  
- `RouteServiceProvider` ainda usa `$namespace` estilo L5 **e** `web.php` usa `::class` imports — híbrido confuso.  
- Controllers mortos/stubs: `CargoController`, `dadosEmpresaController` (sem rotas úteis).  
- Isolamento de dados frágil em `estatisticafin` (email) vs correcto em `ficha`/`Estatistica` (`id_funcionario` + `abort(403)`).

### 6.2 Frontend / Design atual

**Estado visual**
- AdminLTE 3 + Bootstrap 4 + Font Awesome + muitos plugins carregados globalmente (ChartJS, JQVMap, Summernote, etc.) mesmo quando a página não precisa.  
- Login: card AdminLTE padrão, HTML inválido (`<b>Djenda</a>`), sem branding forte.  
- Dashboard: info-boxes coloridas + placeholder de gráfico.  
- Listagens: cards AdminLTE com tabelas bordered; confirmação de delete via `confirm()`.  
- Consulta clínica: melhor ecrã do sistema (tabs de anamnese + odontoograma/plano) — candidato a polir, não a descartar.  
- Footer: “Tecno Excelência”, versão 1.1.

**Problemas de UX**
- Sem design system próprio (cores/tokens).  
- Sidebar dark genérica AdminLTE; logo em fundo branco desalinhado com o resto.  
- Empty states fracos / mensagens erradas (“nenhum paciente para o dia atual” na lista geral).  
- Mobile: AdminLTE ajuda, mas formulários densos (consulta) sofrem.  
- Sem feedback toast consistente; mistura `withInput`, `with('success')`, alerts Bootstrap.  
- Assets npm (Vue2/Mix) praticamente órfãos face ao AdminLTE estático.

### 6.3 DevOps / ambiente

- Sem Docker/Sail configurado de facto para a app.  
- Sem `.env` no repo (correcto); `.env.example` desactualizado (`MAIL_DRIVER`, DB `floridente`).  
- Sem CI aparente no repo.  
- README é o template Laravel — zero documentação do domínio Djenda.  
- Dump SQL é a única fonte de verdade do schema.

---

## 7. Inventário de ficheiros relevantes

```
app/                     Models + Controllers + Requests + Middleware legado
config/                  app, auth, database, dompdf, …
database/migrations/     só users + password_resets
sql/testando.sql         schema + dados reais de desenvolvimento
resources/views/         Blade (AdminLTE)
public/dist + plugins/   AdminLTE estático
routes/web.php           mapa real da aplicação
composer.json            Laravel 10 + dompdf
package.json             Mix 4 / Vue 2 / Bootstrap 4 (legado)
```

**~25 controllers** (~2490 linhas só em Controllers raiz) · **~45 blades** · **13 tabelas** · **0 testes úteis**.

---

## 8. Objectivo-alvo (produto funcional + design premium moderno)

### 8.1 Visão de produto

> **Djenda Clinic OS** — painel clínico-financeiro premium para odontologia: rápido na recepção, claro para o médico, fiável no caixa, auditável para a administração.

Princípios:
- Um fluxo principal por perfil (Recepção / Médico / Admin).  
- Autorização real por papel (server-side).  
- Design com identidade Djenda (não “mais um AdminLTE”).  
- Schema versionado por migrations; dados seedáveis.  
- Deploy previsível em Linux.

### 8.2 Direção visual premium (proposta)

Evitar looks genéricos (roxo/indigo AI, cream+terracotta, dark-mode glow).

**Direção recomendada — “Clinical Trust / Coastal Clinic”**
- **Marca:** Djenda como sinal herói no login e no shell (não só texto de nav).  
- **Paleta:** azul clínico profundo (`#0B3A4A`) + verde-água saúde (`#2A9D8F`) + fundo atmosférico em gradiente suave gelo→névoa (`#F3F7F9` → `#E7EEF2`) com textura subtil; acentos em âmbar só para alertas/dívidas.  
- **Tipografia:** display humanista (ex. *Fraunces* ou *Libre Baskerville* só no brand) + UI sans moderna (*Manrope* ou *Satoshi*) — **nunca** Inter/Roboto/Arial como stack default.  
- **Shell da app:** sidebar clara ou rail fino; content com muito ar; tabelas sem “card prison” desnecessário; cards **só** onde há interacção.  
- **Login:** full-bleed com fotografia real de consultório / atmosfera clínica + brand dominante + 1 headline + 1 CTA.  
- **Motion:** 2–3 intenções — entrada suave do shell, hover nos CTAs, transição de tabs na consulta.  
- **Componentes:** botões com hierarquia clara, badges de estado (agendado / em atendimento / pago / dívida), empty states ilustrados leves.

---

## 9. Plano de execução (tornar funcional + premium)

Ordem pensada para **desbloquear uso real primeiro**, depois endurecer, depois redesenhar.

### Fase 0 — Baseline reproduzível
1. Criar `.env` a partir do example; `APP_KEY`; DB `djenda`.  
2. Importar `sql/testando.sql` **ou** (preferível) converter para migrations + seeders.  
3. `composer install` + garantir autoload.  
4. Documentar utilizadores de teste (regerar passwords; remover emails pessoais do seed público).  
5. Dockerfile / Sail opcional com PHP 8.2 + MySQL 8 + Nginx.

**Critério de saída:** `php artisan serve` sobe e login funciona em Linux.

### Fase 1 — Correcções bloqueadoras (estabilidade)
1. Renomear **todos** os controllers para PascalCase PSR-4 (`PacienteController.php`, etc.) e alinhar `routes/web.php`.  
2. Normalizar paths Blade: pasta `layout`, `login`, `ficha` em minúsculas; `@extends('layout.homeLayout')` em todas as views.  
3. Corrigir `HomeController` → `App\User`.  
4. Remover/`fix` a rota `cartao` ou criar a view.  
5. Alinhar schema ↔ código: coluna `receitas.id_funcionario`; remover escrita de `medico` em `marcacao`.  
6. Trocar SQL concatenado por Query Builder / Eloquent (User + Facturação).  
7. Corrigir unique NIF no update.  
8. Unificar facade PDF.

**Critério de saída:** smoke test manual: login → paciente → marcação → consulta → pagamento → PDF.

### Fase 2 — Segurança e papéis
1. Middleware `RoleMiddleware` (`Admin|Medico|Recepcao`) aplicado nas rotas (não no CSS).  
2. Policies por recurso (paciente, faturação, users).  
3. Throttle no login; regenerar session no auth.  
4. Remover `display:none` como “segurança”; menu passa a renderizar só o permitido.  
5. Auditar mass assignment / `$request->all()`.  
6. Headers básicos (HTTPS, CSRF já existe).

**Critério de saída:** utilizador `Medico` recebe 403 em `/user` e `/facturacao`.

### Fase 3 — Domínio e dados limpos
1. Migrations completas + FKs InnoDB + utf8mb4.  
2. Seeders: clínica, serviços base, admin inicial.  
3. Models com relations e casts; soft deletes onde fizer sentido.  
4. Unificar `planejamento_tratamento` vs `servico_consulta` (escolher uma fonte de verdade).  
5. Estados explícitos de marcação/consulta/pagamento (enums).  
6. Comissão médica configurável (não hardcoded 20%).  
7. Ligar receita a `paciente_id` (além do nome).

**Critério de saída:** `php artisan migrate:fresh --seed` levanta ambiente limpo.

### Fase 4 — UX funcional (antes do “premium”)
1. Completar menu: Serviços, Fichas, Cartão (se produto).  
2. Dashboard real: marcações do dia, caixa do dia, dívidas, próximas consultas do médico.  
3. Toasts / flash padronizados; empty states honestos.  
4. Validação visual consistente nos forms.  
5. Agenda médica com calendário (FullCalendar já está em plugins — usar de verdade).  
6. Pesquisa unificada e paginação coerente.

### Fase 5 — Redesign premium
1. Extrair design tokens CSS (`--brand`, `--surface`, `--accent`, tipografia).  
2. Novo layout shell (Blade components: `<x-app-shell>`, `<x-stat>`, `<x-data-table>`).  
3. Login full-bleed brand-first.  
4. Reestilizar listagens e forms sem “cardite”.  
5. Polir ecrã de consulta (manter tabs; tipografia e odontoograma mais claros).  
6. Templates PDF alinhados à marca Djenda (remover Floridente).  
7. Reduzir JS global; carregar plugins só onde necessário.  
8. Migrar build para Vite (Laravel 10 nativo); remover Mix/Vue2 se não houver SPA.

### Fase 6 — Qualidade e operação
1. Feature tests: auth, roles, CRUD paciente, pagamento.  
2. README real do produto + guia de instalação.  
3. Backup BD + logs.  
4. CI (pint + phpunit).  
5. Checklist LGPD/privacidade clínica (acessos a fichas).

---

## 10. Roadmap por prioridade (checklist operacional)

### Já / imediato
- [ ] Fix case (controllers + views + pastas)  
- [ ] Fix `App\Models\User`  
- [ ] Eliminar SQL injection  
- [ ] Middleware de roles  
- [ ] Schema `receitas` / `marcacao` alinhado  
- [ ] Remover artefacto `public/composer.json`  
- [ ] Branding único: Djenda (limpar Floridente/floridente)

### Curto prazo
- [ ] Migrations + seeders  
- [ ] Menu completo + dashboard útil  
- [ ] Policies + FormRequest authorize real  
- [ ] Agenda calendário  
- [ ] Testes smoke

### Médio prazo
- [ ] Design system premium + login + shell  
- [ ] Vite + limpeza de assets  
- [ ] Refactor Eloquent nas áreas financeiras  
- [ ] Configurações (comissão, formato fatura, dados empresa) num ecrã só

### Mais tarde / opcional
- [ ] App API (mobile recepção)  
- [ ] Notificações SMS/WhatsApp de marcação  
- [ ] Assinatura digital de receita  
- [ ] Multi-clínica / multi-caixa

---

## 11. Riscos se modernizar sem estabilizar

| Risco | Impacto |
|---|---|
| Redesign em cima de paths `Layout` | UI nova continua a 500 em Linux |
| Migrar para Livewire/Vue sem corrigir auth | Superfície de ataque maior |
| Apagar AdminLTE cedo demais | Perda do ecrã de consulta (mais complexo) |
| `migrate:fresh` em BD com dados reais | Perda de histórico clínico/financeiro |
| Mudar nomes de status sem mapear | Quebra faturação e dívidas |

**Recomendação:** Fases 0→2 antes de qualquer redesign visual grande.

---

## 12. Estimativa de esforço técnico (não calendário)

| Fase | Invasividade | Componentes tocados |
|---|---|---|
| 0 Baseline | Baixa | env, SQL, docs |
| 1 Bloqueadores | Média | routes, controllers rename, views paths, 2–3 queries |
| 2 Segurança | Média | Kernel/middleware, routes groups, policies |
| 3 Domínio | Alta | migrations, models, seeds, possivelmente dados |
| 4 UX funcional | Média | layout menu, home, algumas blades |
| 5 Premium UI | Alta | layout, CSS tokens, login, components, PDFs |
| 6 Qualidade | Média | tests, CI, README |

---

## 13. Critérios de “done” (definição de pronto)

O projecto considera-se **funcional e premium** quando:

1. Sobe de forma limpa em Linux com `composer install` + migrations + seed.  
2. Três perfis autenticam e **só** veem/fazem o que lhes compete (403 real).  
3. Fluxo completo recepção→clínico→caixa→PDF sem erros.  
4. UI tem identidade Djenda reconhecível no primeiro ecrã (login + shell).  
5. Sem SQL concatenado; sem secrets/emails pessoais no repositório.  
6. README do produto + pelo menos testes de auth/roles/pagamento.  
7. Branding único (Djenda); zero referências Floridente em UI/PDF.

---

## 14. Apêndice A — Matriz de papéis desejada

| Área | Admin | Recepção | Médico |
|---|---|---|---|
| Pacientes | CRUD | CRUD | Leitura (seus) |
| Marcações | CRUD | CRUD | Leitura / própria agenda |
| Consultas / Ficha | Total | Limitado | Próprios pacientes |
| Serviços | CRUD | Leitura | Leitura |
| Tesouraria / Dívidas | Sim | Sim | Não |
| Contabilidade / Produtividade | Sim | Não* | Só a sua (prod./estat.) |
| Utilizadores / Sobre | Sim | Não | Não |
| Receitas | Sim | Não | Sim |

\*Ajustável conforme regra de negócio da clínica.

---

## 15. Apêndice B — Quick wins de design (baixo risco)

Mesmo antes do redesign completo:
1. Corrigir HTML do login e aplicar hero brand Djenda.  
2. CSS tokens mínimos no layout (cores + fontes).  
3. Remover `demo.js` / `dashboard.js` / plugins JS não usados do layout global; adicionar `@stack('scripts')`.  
4. Substituir info-boxes gritantes por estat cards sóbrios.  
5. Padronizar botões primários/secundários e badges de estado.  
6. Empty states com uma frase útil + CTA (“Agendar primeira marcação”).  
7. Ligar Select2/SweetAlert2 (já em `public/plugins`) ou remover as classes mortas.  
8. Unificar documentos PDF sob logo/nome `$sobre` (Djenda) — remover `Floridente.jpg`.

---

## 16. Apêndice C — Achados aprofundados (controllers / schema / UI)

### C.1 Matriz resource (completo vs stub)

| Controller | index | create | store | show | edit | update | destroy | Extra |
|---|---|---|---|---|---|---|---|---|
| User | ✅ | ✅ | ✅ | ❌ | ✅† | ❌ | ✅ | search |
| funcionario / paciente / servico | ✅ | ✅ | ✅ | ❌ | ✅ | ✅ | ✅ | search |
| marcacao | ✅ | ❌* | ✅ | ✅* | ✅ | ✅ | ✅ | search, agendaMedico |
| consulta | ✅ | ❌ | ✅ | ✅ | ❌ | ✅ | ❌ | search, procedimentos |
| facturacao | ✅ | ❌ | ❌ | ✅ PDF | ✅ | ✅ | ❌ | search, proforma, liquidar |
| ficha | ✅ | — | — | ✅ PDF | — | — | — | search |
| Medicos / Receita / Estatística* / Contabilidade / Sobre | parcial | — | — | — | — | — | — | ver secção 2.3 |

\* `marcacao.show` = formulário de create · † view `users/edit` **em falta**

### C.2 Integridade do dump (amostra)

| Relação | Problema |
|---|---|
| `users` → `funcionarios` | 6/9 órfãos (só ids 27, 38, 39 existem no extract) |
| `marcacao` → `pacientes` | ~49/64 com paciente ausente |
| `consultas.id_funcionario` | ~94/94 NULL ou 0 |
| `pagamento` → `pacientes` | vários `id_paciente=0` ou ausentes |
| `planejamento_tratamento` / `procedimentos_realizados` | 0 rows — schema morto; fluxo real = `servico_consulta` |

### C.3 Models problemáticos

- `Factura`, `Empresa` — vazios; faturação não os usa.  
- `Cargo` → tabela `cargos` inexistente.  
- `Pagamento` → pluralização errada + fillable vazio.  
- `Ficha` — alias sobre `pacientes`.  
- `Consultas` fillable sem `id_funcionario`; `Servico_Consulta` fillable sem `status`.

### C.4 UI — notas por área (1–5)

| Área | Nota | Nota-chave |
|---|---|---|
| Layout / menu | 3 | Completo mas hide via CSS; assets demo |
| Login | 2 | Genérico; HTML inválido; sem identidade |
| Dashboard | 3.5 | Melhor página “produto”; gráfico placeholder |
| Pacientes / Marcações | 3–3.5 | Forms bons; bugs HTML/Select2 |
| Consultas | 3.5 | Fluxo clínico forte; UI pesada no mobile |
| Faturação / Receita | 3–3.5 | PDFs bons; UI app irregular |
| Brand global | 2 | Djenda vs Floridente vs Tecno Excelência |
| Mobile | 2.5 | Sidebar ok; tabelas sem `table-responsive` |

---

## 17. Conclusão

**Djenda já tem o coração de um software clínico odontológico útil** (marcação → atendimento com plano → caixa → PDF). O que falta não é “inventar o produto”, é:

1. **Endurecer** (Linux-safe, auth real, SQL seguro, schema versionado).  
2. **Completar** (menu, dashboard, dados limpos, testes).  
3. **Elevar** (identidade visual premium, UX focada por perfil, assets modernos).

Seguir as Fases 0–6 neste documento é o caminho mais seguro para ficar **funcional de verdade** e com **design premium moderno**, sem destruir o domínio já construído.

---

*Documento gerado por auditoria estática do repositório, enriquecida com revisões aprofundadas de controllers, schema/SQL e UI. Não substitui testes de penetração nem validação clínica com a equipa da Clínica Djenda.*
