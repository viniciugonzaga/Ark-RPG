<div class="container">

<p align="center">
  <img src="public/favicon.png" width="400">
</p>

<h1 align="center">Ark RPG</h1>

Plataforma completa para fichas, rolagens e mesas em tempo real de um RPG de mesa inspirado no universo de sobrevivência, evolução e exploração de **ARK: Survival Evolved**. Disponível como **site**, **app mobile instalável (PWA)** e **programa de computador (Ark Desktop)** — todos com a mesma conta e as mesmas fichas.

> **Aviso de direitos:** projeto independente criado por fã. ARK: Survival Evolved e todos os seus elementos pertencem aos respectivos criadores e detentores de direitos. Este projeto não possui vínculo oficial com a desenvolvedora ou publicadora do jogo.

**Aplicação publicada:** [rpgark.com.br](https://rpgark.com.br) · **Versão atual:** 3.0.0 · **Ark Desktop:** [Releases](https://github.com/viniciugonzaga/Ark-RPG/releases/latest)

---

## Índice

- [Visão geral](#visão-geral)
- [Novidades da v3.0](#novidades-da-v30)
- [Funcionalidades](#funcionalidades)
- [Versão web, mobile e desktop](#versão-web-mobile-e-desktop)
- [Stack tecnológica](#stack-tecnológica)
- [Arquitetura e pastas](#arquitetura-e-pastas)
- [Rotas](#rotas)
- [Modelo de dados](#modelo-de-dados)
- [Fórmulas de dados](#fórmulas-de-dados)
- [Temas de peculiaridade](#temas-de-peculiaridade)
- [Desempenho](#desempenho)
- [Segurança](#segurança)
- [Publicação (Hostinger via Git)](#publicação-hostinger-via-git)
- [Desenvolvimento local e testes](#desenvolvimento-local-e-testes)
- [Histórico de versões](#histórico-de-versões)

---

## Visão geral

O **Ark RPG** é uma aplicação **Laravel 12** que centraliza a experiência do sistema RPG-Ark: criação e gestão de fichas, rolagens de dados com atributos e armas da ficha, eventos aleatórios do mundo ARK, mesas online com rolagens visíveis em tempo real para o mestre, livro de regras e um minijogo.

A identidade visual é original — estética tecnológica, selvagem e futurista, com DNA, scanlines e neon — e cada ficha muda de cor e de efeito conforme a **origem** e a **peculiaridade** do personagem.

---

## Novidades da v3.0

| Área | O que mudou |
| --- | --- |
| Mobile (PWA) | Shell de app com barra de abas e gaveta "Mais"; telas próprias para Início, Fichas, Ficha (em abas), Criar/Editar, Perfil e Sessão; demais telas adaptadas. Troca web ↔ mobile automática; o app instalado no celular abre direto no mobile |
| Ark Desktop | Programa para Windows, macOS e Linux feito com **Tauri 2** (pasta `desktop/`), gerado pelo GitHub Actions |
| Ficha | Campo **Título** (ex.: "Domador de Feras"), **Arsenal** com várias armas e fórmulas multi-dado (`3d12+3d6+2d8+1d10+5`), margem de ameaça, multiplicador de crítico e rolagem rápida; inventário em coluna própria e sem recuo; tudo no banco e no PDF |
| Temas | Paleta de 5 tons e efeito visual exclusivo por peculiaridade |
| Compartilhamento | Resgate gera uma cópia 100% independente (dados, relações e arquivos de imagem próprios) |
| Navbar | Página atual em ciano claro e brilhante (antes roxo e escuro); sub-páginas mantêm o item ativo |
| Desempenho | Carregamento sem esperar imagens, barra de progresso, pré-carregamento de links, partículas leves, PDF sob demanda, Service Worker v3, uma consulta de sessão por página |
| Publicação | Hostinger instala pelo Git (branch `producao` montado pelo Actions); migrations e caches por links de manutenção, sem terminal |
| Correções | Relações sobrepostas por colunas legadas, erro 500 em mutação/ritual sem descrição, imagens com maiúsculas erradas, download do manual, tempo real da mesa na Hostinger, troca de dono via formulário, rotas de manutenção abertas |

---

## Funcionalidades

### Conta

- Cadastro, login, logout, verificação de e-mail, recuperação e troca de senha, exclusão de conta (Laravel Breeze).
- Perfil com foto, **Crystal ID** público (`CRY-XXXXXXXX`) e cargo `jogador` ou `mestre` (o mestre abre mesas).

### Fichas de personagem

| Recurso | Descrição |
| --- | --- |
| Identificação | Nome, **título**, nível, idade, origem e peculiaridade |
| Aparência | Imagem do personagem (JPG, PNG, WEBP até 2 MB) |
| Tema de fundo | Imagem própria (JPG, PNG, WEBP, GIF, BMP; 10 KB a 8 MB) ou fundo automático por origem/peculiaridade |
| Atributos | Força (FOR), Agilidade (AGI), Inteligência (INT), Vigor (VIG), Sorte (SET) em árvore visual |
| Status vitais | Vida, Armadura, Determinação, Fôlego, Resistência |
| Componentes | Mutações, bônus, poderes de sobrevivente e rituais/pactos/conjurações ilimitados |
| Arsenal | Várias armas por ficha: nome, fórmula de acerto, fórmula de dano, margem de ameaça, multiplicador de crítico e notas; rolagem rápida direto da ficha |
| Inventário | Texto livre, alinhado à esquerda, respeitando as quebras de linha |
| Lore | História do personagem |
| Fixação | Até 3 fichas fixadas no topo |
| Compartilhamento | Código de 8 caracteres; quem resgata recebe uma cópia independente |
| PDF | Ficha completa com capa temática, história, mutações e bônus, arsenal, inventário, poderes e rituais; paginação automática |

### Rolagens

| Recurso | Descrição |
| --- | --- |
| Dados | D4, D6, D8, D10, D12, D20, D100 com animação 3D |
| Ficha | Atributos e bônus carregados da ficha selecionada |
| Modos | Somar tudo ou maior valor |
| Armas | Rolagem de acerto (maior dado + bônus), dano (soma) e crítico (dados × multiplicador + bônus) com fórmulas multi-dado |
| Eventos | Sobrevivência, efeitos, itens, minérios, raridades, drops, traumas, joias e frutas (`config/eventos.php`) |
| Crítico | Popup para 20 natural |
| Histórico | Último resultado de dado e de evento por usuário |

### Mesa online

- O mestre cria a mesa e recebe um código de 6 caracteres; jogadores entram pelo código.
- Rolagens aparecem em tempo real para o mestre via **Server-Sent Events** (`/sessao/stream`), com reconexão e polling de reserva.
- Busca de jogador por Crystal ID, encerramento da mesa e bloqueio de entrada duplicada.

### Regras, PWA e minijogo

- `/regras`: manual do sistema com download em PDF, instalação do Ark Mobile, verificação de atualização e download do Ark Desktop.
- **Dino Runner** (`/jogo`): física própria, obstáculos progressivos, sons via Web Audio e recorde salvo no servidor.

---

## Versão web, mobile e desktop

### Como a tela certa é escolhida

| Peça | Arquivo | Papel |
| --- | --- | --- |
| Detector no navegador | `resources/views/partials/ark-device.blade.php` | Mede a tela, grava o cookie `ark_view` e recarrega uma vez se o servidor escolheu errado |
| Regra no servidor | `app/Support/DeviceMode.php` | Decide `web` ou `mobile` |
| Troca das telas | `app/Http/Middleware/DetectViewMode.php` | No modo mobile, coloca `resources/views/mobile` na frente da busca de views |

Prioridade da decisão: escolha manual (`?view=mobile|web|auto`, salva no cookie `ark_view_pref`) → app instalado no celular (`?source=pwa`, cookie `ark_pwa`) → Ark Desktop (`?source=desktop`) → tela medida pelo navegador → User-Agent no primeiro acesso.

Telas de toque com lado menor até 820 px e janelas até 768 px usam o mobile; girar o celular não troca a versão. No PC, redimensionar a janela troca automaticamente, a não ser que haja um formulário sendo preenchido.

### Telas mobile

`resources/views/mobile/`: `layouts/app` (barra superior, barra de abas, gaveta "Mais", banner de sessão), `welcome`, `fichas/index`, `fichas/show`, `fichas/create`, `fichas/edit` (formulário compartilhado `fichas/_form`), `perfil`, `session/entrar`. Rolagens, mesa, sessão do mestre, jogo, regras e telas de conta usam as versões web adaptadas por `public/css/ark-mobile.css`.

### Ark Desktop (Tauri)

- `desktop/src-tauri`: app Tauri 2 que abre uma splash local, confere a internet e carrega `https://rpgark.com.br/?source=desktop`.
- Links externos e `target="_blank"` abrem no navegador padrão; o conteúdo remoto não recebe permissões nativas.
- `.github/workflows/desktop.yml` gera `.exe`, `.msi`, `.dmg` (Apple Silicon e Intel), `.AppImage` e `.deb` e publica em Releases. Rode em **Actions → ARK Desktop → Run workflow** ou crie uma tag `desktop-vX.Y.Z`.
- Como o programa carrega o site, atualizações do site chegam ao Desktop sem reinstalar.

---

## Stack tecnológica

| Camada | Tecnologias |
| --- | --- |
| Backend | PHP 8.2+, Laravel 12, Eloquent, Laravel Breeze, Pest, Resend |
| Frontend | Blade, Alpine.js, Tailwind CSS 3, Vite 7, Axios, JS próprio em `public/js` |
| PDF | html2canvas + jsPDF (carregados só ao gerar) |
| PWA | Manifest, Service Worker v3 |
| Desktop | Tauri 2 (Rust) |
| Infraestrutura | Hostinger (compartilhada, LiteSpeed), MySQL, SSL, domínio Registro.br, GitHub Actions |

---

## Arquitetura e pastas

```
Ark-RPG/
├── app/
│   ├── Http/Controllers/        Fichas, rolagens, mesa, sessão, perfil, mídia, regras, Dino
│   ├── Http/Middleware/         DetectViewMode (web x mobile)
│   ├── Http/ViewComposers/      Sessão ativa (1 consulta por requisição)
│   ├── Models/                  User, Character, Mutation, Bonus, SurvivorPower, Ritual, RollLog, Session...
│   └── Support/                 ArkTheme (temas), DiceFormula (fórmulas), DeviceMode
├── config/ark.php               Versão, versão dos assets, link do Ark Desktop
├── database/migrations/
├── desktop/                     Ark Desktop (Tauri)
├── public/
│   ├── build/                   CSS/JS do Vite (versionado: a Hostinger não compila)
│   ├── css/ ark-core · ark-ficha · ark-mobile
│   ├── js/  ark-core · ark-dice · ark-arsenal · ark-fx
│   ├── images/ icons/ pdfs/
│   ├── manifest.webmanifest
│   └── sw.js
├── resources/views/
│   ├── fichas/                  index, create, edit, show + _arsenal_editor, _arma_card, _pdf, _share
│   ├── mobile/                  telas da versão mobile
│   ├── partials/                ark-head, ark-device, ark-scripts, pwa-globals, rolagens-sistema
│   └── ...                      layouts, components, rolagens, master, session, regras, auth
├── routes/web.php · auth.php
├── tests/Feature/ArkV3Test.php
├── .github/workflows/           producao.yml (deploy) · desktop.yml (instaladores)
├── .htaccess                    Encaminha tudo para public/ quando instalado no public_html
├── DEPLOY.md · deploy.sh
└── composer.json · package.json · vite.config.js
```

---

## Rotas

Use `php artisan route:list` para a lista exata.

### Públicas

| Método | URI | Uso |
| --- | --- | --- |
| GET | `/` | Início |
| GET | `/regras` · `/regras/download` | Livro de regras e download do PDF |
| GET | `/jogo` | Dino Runner |
| GET | `/offline` | Página offline do PWA |
| GET | `/media/{path}` | Entrega de imagens enviadas |
| GET | `/up` | Verificação de saúde |

### Autenticadas (`auth` + `verified`)

| Método | URI | Uso |
| --- | --- | --- |
| GET/POST | `/fichas` | Listar · criar |
| GET | `/fichas/create` · `/fichas/{id}` · `/fichas/{id}/edit` | Formulário · ver · editar |
| PUT/PATCH · DELETE | `/fichas/{id}` | Atualizar · excluir |
| POST | `/fichas/{id}/share` · `/fichas/resgatar` · `/fichas/{id}/pin` | Compartilhar · resgatar · fixar |
| GET | `/rolagens` · `/rolagens/char/{id}` | Rolagens · ficha em JSON (com arsenal) |
| POST | `/rolagens/save` · `/rolagens/arma/salvar` | Último resultado · salvar arma |
| GET | `/perfil` · `/profile` | Perfil · conta (senha e exclusão) |
| PATCH · DELETE | `/profile` | Atualizar · excluir conta |
| GET/POST | `/dino-record` | Recorde do Dino |

### Mestre e sessão (`auth`)

| Método | URI | Uso |
| --- | --- | --- |
| GET | `/mestre/mesa` · `/mestre/buscar/{crystalId}` | Painel · busca de jogador |
| POST | `/mestre/criar-mesa` · `/mestre/sessao/{code}/encerrar` | Criar · encerrar mesa |
| GET | `/mestre/sessao/{code}` · `/mestre/sessao/{code}/participantes` | Mesa ao vivo · participantes |
| GET/POST | `/sessao/entrar` | Entrar por código |
| GET | `/sessao/minha-sessao` · `/sessao/stream` | Sessão ativa · tempo real (SSE) |
| POST | `/sessao/sair` | Sair |

### Manutenção (login com cargo **mestre**)

| URI | Equivale a |
| --- | --- |
| `/manutencao/status` | `php artisan migrate:status` + `about` |
| `/manutencao/migrar` | `php artisan migrate --force` + `optimize:clear` |
| `/manutencao/otimizar` | `config:cache`, `route:cache`, `view:cache` |
| `/limpar-cache` | `php artisan optimize:clear` |
| `/criar-link-storage` | `php artisan storage:link` |

---

## Modelo de dados

### users

`id`, `name`, `email`, `password`, `crystal_id`, `cargo` (`jogador`/`mestre`), `foto`, `dino_record`, timestamps.

### fichas (`App\Models\Character`)

| Coluna | Descrição |
| --- | --- |
| `user_id` | Dono |
| `name`, `titulo` | Nome e título (até 80 caracteres) |
| `image`, `background_image` | Pele e tema de fundo |
| `level`, `age`, `class_main`, `class_sub` | Nível, idade, origem, peculiaridade |
| `for`, `agi`, `int`, `vig`, `set` | Atributos |
| `vida`, `armadura`, `determinacao`, `folego`, `resistencia` | Status vitais |
| `lore` | História |
| `inventario` | Inventário em texto |
| `armas` | Arsenal em JSON: `[{nome, acerto, dano, margem, multiplicador, notas}]` |
| `arsenal` | Coluna legada, mantida como backup (antes misturava inventário e armas) |
| `share_code`, `is_resgatada`, `original_user_id`, `original_character_id` | Compartilhamento e origem da cópia |
| `is_pinned` | Fixada |
| `mutations`, `bonuses`, `powers`, `rituals` | Colunas JSON legadas sem uso; o model sempre usa as tabelas relacionadas |

### Tabelas relacionadas

| Tabela | Campos principais |
| --- | --- |
| `mutations` | `character_id`, `origin` (padrão "Inicial"), `name`, `description` |
| `bonuses` | `character_id`, `name`, `value` |
| `survivor_powers` | `character_id`, `name`, `description` |
| `rituals` | `character_id`, `type` (ritual/pacto/conjuracao), `name`, `description` |
| `roll_logs` | Último resultado por usuário |
| `game_sessions` · `game_session_participants` | Mesas e participantes |
| `sessions`, `cache`, `cache_locks`, `password_reset_tokens` | Infraestrutura do Laravel |

---

## Fórmulas de dados

`app/Support/DiceFormula.php` (servidor) e `public/js/ark-dice.js` (navegador) seguem as mesmas regras:

- Qualquer combinação de grupos e um modificador: `4d20+5`, `3d12+3d6+2d8+1d10+5`, `d20`, `10`.
- Dados do mesmo tamanho se somam (`2d6+2d6+3` → `4d6+3`), mantendo a ordem digitada.
- Faces aceitas: 2, 3, 4, 6, 8, 10, 12, 20 e 100; até 100 dados por grupo.
- **Acerto:** rola todos e usa o maior resultado + bônus. **Dano:** soma tudo. **Crítico:** só os dados são multiplicados; o bônus entra uma vez (manual, capítulo de Crítico).
- O editor de arsenal mostra o mínimo e o máximo de cada fórmula e marca fórmulas inválidas.

---

## Temas de peculiaridade

Definidos em `app/Support/ArkTheme.php` (cores, efeitos, fundos, marcas d'água, árvore de atributos) e desenhados por `public/css/ark-ficha.css` + `public/js/ark-fx.js`.

| Peculiaridade | Cor principal | Efeito |
| --- | --- | --- |
| Padrão | `#00f2ff` | Varredura do Cristal |
| Caribidis | `#facc15` | Faíscas Douradas |
| Pandora | `#eab308` / `#22c55e` | Esporos da Caixa |
| Pandemônio | `#991b1b` | Pulso Carmesim |
| Argana | `#3b82f6` | Runas Arcanas |
| Cabibis | `#f8fafc` | Geada Celeste |
| Hades | `#f97316` | Brasas do Submundo |
| Abismo | `#7e22ce` | Vórtice do Vazio |
| Hipnos | `#dc2626` / `#93c5fd` | Espiral Hipnótica |

Os efeitos pausam com a aba oculta, usam menos partículas no celular e ficam estáticos com "reduzir movimento" ativado.

---

## Desempenho

- Tela de carregamento só no primeiro acesso, sumindo quando o HTML fica pronto (não espera imagens); depois, barra de progresso.
- Pré-carregamento de links ao passar o mouse ou tocar.
- Uma única animação de partículas, proporcional à tela e desligada no celular.
- Bibliotecas de PDF baixadas só ao clicar em "Gerar PDF".
- Fontes carregadas uma vez, com `preconnect`.
- Sessão ativa consultada uma vez por requisição (antes, uma vez por view renderizada); listagem de fichas sem carregar relações não usadas; checagem de colunas em cache.
- Service Worker v3: assets cache-first, fontes stale-while-revalidate, páginas network-first com navigation preload, limite de itens em cache e limpeza das páginas guardadas ao sair da conta.

---

## Segurança

- Sessão `web`, CSRF em todos os formulários, `auth` + `verified` nas áreas de jogador.
- Propriedade de ficha verificada em todas as ações; atualização aceita só campos da lista permitida.
- Uploads validados por extensão, MIME real e tamanho.
- Rotas de manutenção restritas a mestres.
- `.htaccess` da raiz expõe só a pasta `public/`.
- Ark Desktop sem APIs nativas para o conteúdo remoto.

---

## Publicação (Hostinger via Git)

Resumo (guia completo em **[DEPLOY.md](DEPLOY.md)**):

1. Push no `main` → **Actions "Produção (Hostinger)"** roda `composer install --no-dev` e `npm run build` e publica o resultado no branch **`producao`**.
2. Hostinger (**hPanel → Avançado → Git**) instala o branch `producao` no `public_html`; o webhook atualiza a cada mudança.
3. `.env` e `storage/app/public` ficam só no servidor e nunca são sobrescritos.
4. Migrations e caches: `/manutencao/migrar` e `/manutencao/otimizar`, logado como mestre.

---

## Desenvolvimento local e testes

```bash
composer install
cp .env.example .env && php artisan key:generate
php artisan migrate
npm install && npm run dev      # ou npm run build
php artisan serve
php artisan test --filter=ArkV3
```

O PWA funciona em `localhost`. Para forçar uma versão: `http://localhost:8000/?view=mobile`, `?view=web` ou `?view=auto`.

Ark Desktop local (opcional, precisa de Rust e das dependências do Tauri): `cd desktop && npm install && npm run dev`.

---

## Histórico de versões

| Versão | Destaques |
| --- | --- |
| 3.0.0 | Mobile PWA, Ark Desktop, título, arsenal multi-dado, temas de peculiaridade, otimização, deploy por Git |
| 2.6.7 | Tema de fundo por ficha, fixação de fichas, compartilhamento por código, PDF paginado |

</div>
