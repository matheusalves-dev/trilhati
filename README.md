# TrilhaTI — Gerenciador de Trilhas de Estudo e Certificações em T.I.

Sistema web para **estudantes de T.I. e profissionais em início de carreira** planejarem e acompanharem a preparação para certificações (gratuitas e pagas). O estudante cria uma trilha de estudo ligada a uma certificação, divide o conteúdo em etapas (vídeos, leituras, laboratórios e simulados) e marca o que já concluiu. O sistema calcula sozinho o **progresso** da trilha e a **situação do prazo**: *no prazo*, *em risco* ou *atrasada*.

Projeto de Inovação III — Unidade 2 (desenvolvimento). A definição do problema, o backlog, as user stories, o modelo de dados e o protótipo estão na Unidade 1, em [`docs/modelagem.pdf`](docs/modelagem.pdf).

## Tecnologias

- **Back-end:** PHP 8.1 ou mais novo (sem framework), com PDO e consultas preparadas
- **Banco de dados:** MySQL 8 ou MariaDB 10.4+ (o que vem no XAMPP)
- **Front-end:** HTML5, CSS3 e JavaScript puro, com layout responsivo
- **Segurança:** senhas com `password_hash()`, consultas parametrizadas (contra SQL Injection), token CSRF nos formulários, `htmlspecialchars()` contra XSS e credenciais no arquivo `.env`
- **Ambiente:** XAMPP (Apache + MySQL) e VS Code
- **Gestão:** Git, GitHub e GitHub Projects

## Como executar

### Opção 1 — XAMPP (recomendado)

1. Instale o [XAMPP](https://www.apachefriends.org/) e, no painel, clique em **Start** no **Apache** e no **MySQL**.
2. Clone o repositório dentro da pasta `htdocs` do XAMPP (no Windows, `C:\xampp\htdocs`):
   ```bash
   git clone <link do repositório> trilhati
   ```
3. Crie o banco: abra `http://localhost/phpmyadmin`, clique em **Importar**, escolha `db/schema.sql` e execute. Depois importe `db/seed.sql` (dados de exemplo).
   *Pelo terminal:* `mysql -u root -p < db/schema.sql` e `mysql -u root -p < db/seed.sql`.
4. Copie o arquivo `.env.example` para `.env` e preencha os dados do banco. No XAMPP padrão, o usuário é `root` e a senha fica em branco.
5. Acesse **http://localhost/trilhati/** (redireciona para `public/`).

### Opção 2 — servidor embutido do PHP

Com PHP 8 e MySQL instalados, depois dos passos 3 e 4 acima:

```bash
php -S localhost:8000 -t public
```

Acesse **http://localhost:8000**.

### Usuários de teste (criados pelo `db/seed.sql`)

| Perfil | E-mail | Senha |
|---|---|---|
| Estudante | `estudante@teste.com` | `Teste@123` |
| Administrador | `admin@trilhati.com` | `Admin@123` |

Você também pode criar uma conta nova em **Cadastre-se** na tela de login.

## Funcionalidades

Itens do Product Backlog da Unidade 1:

- [x] **PB01** — Cadastro e login de usuários (senha com hash, mínimo de 8 caracteres)
- [x] **PB02** — CRUD de trilhas de estudo (criar, listar, editar, excluir com confirmação)
- [x] **PB03** — CRUD de etapas da trilha (com link opcional e horas estimadas)
- [x] **PB04** — Marcar e desmarcar etapa como concluída (grava a data de conclusão)
- [x] **PB05** — Progresso automático da trilha (% de etapas e horas restantes)
- [x] **PB06** — Situação do prazo: no prazo, em risco ou atrasada (RN05)
- [x] **PB07** — Catálogo de certificações com CRUD pelo administrador
- [x] **PB08** — Buscar e filtrar trilhas por texto, status e área
- [x] **PB09** — Permissões por perfil, na forma básica: só o administrador gerencia o catálogo, e cada estudante vê só as próprias trilhas
- [ ] **PB10** — Reordenar etapas (as etapas aparecem na ordem de cadastro)
- [ ] **PB11** — Diário de horas estudadas por dia (fora do MVP)
- [ ] **PB12** — Recuperação de senha por e-mail (precisa de servidor de e-mail)
- [ ] **PB13** — Exportar trilha em PDF (fora do MVP)
- [ ] **PB14** — Gráficos de evolução por semana (versão futura)
- [ ] **PB15** — Lembretes por e-mail e trilhas compartilhadas (versão futura)

### Regras de negócio implementadas

| Regra | Onde no código |
|---|---|
| RN01 — e-mail único e senha com 8+ caracteres, guardada como hash | `src/validacao.php`, `src/repositorios.php` |
| RN02 — data-meta futura e depois da data de início | `src/validacao.php` |
| RN03 — horas maiores que zero; link com http(s) | `src/validacao.php` |
| RN04 — progresso = etapas concluídas ÷ total; trilha vira "concluída" com 100% | `src/progresso.php` |
| RN05 — "Atrasada" se a meta passou; "Em risco" se o progresso estiver mais de 10 pontos abaixo do tempo decorrido | `src/progresso.php` |
| RN06 — excluir a trilha exclui as etapas (com confirmação) | `public/trilha_excluir.php`, `src/repositorios.php` |
| RN07 — cada estudante só acessa as próprias trilhas e etapas | consultas filtradas por `usuario_id` em `src/repositorios.php` |
| RN08 — só o admin gerencia certificações; certificação em uso não pode ser excluída | `src/auth.php`, `public/certificacao_excluir.php` |

## Estrutura do repositório

```
trilhati/
├── README.md
├── .env.example          modelo das variáveis de ambiente (o .env não vai para o GitHub)
├── .htaccess             bloqueia o acesso ao .env pelo navegador (src/ e db/ também têm o seu)
├── index.php             atalho que redireciona para public/
├── db/
│   ├── schema.sql        criação do banco e das tabelas (modelo da Unidade 1)
│   └── seed.sql          dados de exemplo e usuários de teste
├── src/                  lógica do sistema (não fica exposta no navegador)
│   ├── bootstrap.php     inicia a sessão e carrega os arquivos abaixo
│   ├── config.php        leitura do .env
│   ├── db.php            conexão PDO com o banco
│   ├── auth.php          login, sessão e permissões por perfil
│   ├── validacao.php     validações do servidor (RN01 a RN03)
│   ├── progresso.php     cálculo do progresso e da situação do prazo (RN04, RN05)
│   ├── repositorios.php  consultas ao banco (CRUD)
│   ├── helpers.php       funções de apoio (escape, CSRF, datas, mensagens)
│   └── layout.php        cabeçalho, menu e rodapé
├── public/               páginas acessadas pelo navegador
│   ├── index.php         login
│   ├── cadastro.php      criar conta
│   ├── trilhas.php       Minhas trilhas (listar, buscar, filtrar)
│   ├── trilha_form.php   nova trilha / editar trilha
│   ├── trilha_ver.php    detalhe da trilha (etapas, progresso e prazo)
│   ├── trilha_excluir.php
│   ├── etapa_form.php    nova etapa / editar etapa
│   ├── etapa_toggle.php  marcar ou desmarcar etapa concluída
│   ├── etapa_excluir.php
│   ├── certificacoes.php catálogo de certificações
│   ├── certificacao_form.php / certificacao_excluir.php   (administrador)
│   ├── logout.php
│   └── assets/           css/style.css e js/app.js
└── docs/
    ├── modelagem.pdf     documento da Unidade 1
    ├── modelagem/        DER e fluxograma
    ├── prototipo/        telas do protótipo e protótipo navegável
    ├── prints/           prints do sistema rodando
    ├── testes.md         plano e resultados dos testes funcionais
    └── validacao.md      validação com usuários
```

## Limitações

- **Sem recuperação de senha:** exigiria um servidor de e-mail, fora do escopo do semestre.
- **Custos das certificações pagas em branco nos dados de exemplo:** os preços mudam com frequência, então o administrador preenche o valor oficial vigente. Até lá, o sistema mostra "consulte o site oficial".
- **Etapas na ordem de cadastro:** ainda não dá para reordenar (PB10).
- **Situação do prazo calculada por etapas:** o progresso conta etapas concluídas, não horas. Uma etapa longa pesa igual a uma curta.
- **Sem lembretes, gráficos ou exportação:** ficaram para versões futuras (PB13 a PB15).

## Documentação

- Modelagem da Unidade 1 (problema, backlog, user stories, DER, script SQL e protótipo): [`docs/modelagem.pdf`](docs/modelagem.pdf)
- DER e fluxograma: [`docs/modelagem/`](docs/modelagem/)
- Protótipo das telas: [`docs/prototipo/`](docs/prototipo/)
- Prints do sistema rodando: [`docs/prints/`](docs/prints/)
- Testes funcionais: [`docs/testes.md`](docs/testes.md)
- Validação com usuários: [`docs/validacao.md`](docs/validacao.md)

## Autor

**Matheus Alves Moreira de Oliveira** — Análise e Desenvolvimento de Sistemas (ADS), Faculdade de Tecnologia e Inovação Senac-DF
Projeto de Inovação III — Profª Marcileide Cardoso de Souza
