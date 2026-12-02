# Plano de testes funcionais — TrilhaTI

Testes executados no sistema rodando, pelo navegador, cobrindo as quatro operações do CRUD (trilhas, etapas e certificações) e as regras de negócio RN01 a RN08 da Unidade 1.

**1ª execução:** 21/11/2026, com o servidor embutido do PHP 8.3 e um navegador Chromium automatizado, usando um banco de teste com o mesmo esquema de `db/schema.sql` e os dados de `db/seed.sql`.  
**Resultado:** 30 de 30 casos passaram.

> Antes da entrega, repita os casos principais no XAMPP (MySQL) e registre aqui se algo mudar.

| ID | História / regra | Cenário | Resultado esperado | Resultado obtido | Status |
|---|---|---|---|---|---|
| CT01 | US01 | Login com senha incorreta | Mensagem "E-mail ou senha inválidos" | Mensagem exibida: "E-mail ou senha inválidos. Tente novamente." | Passou |
| CT02 | US01 | Cadastro com senha de 3 caracteres | Recusa (RN01: mínimo 8 caracteres) | Cadastro recusado com "A senha deve ter no mínimo 8 caracteres." | Passou |
| CT03 | US01 | Cadastro com e-mail já existente | Recusa (RN01: e-mail único) | Recusado com "Este e-mail já está cadastrado." | Passou |
| CT04 | US01 | Cadastro válido | Conta criada, senha gravada só como hash | Conta criada e redirecionada para Minhas trilhas; senha gravada como hash ($2y$10$...) | Passou |
| CT05 | US01/US03 | Login válido e listagem | Mostra as trilhas do usuário lidas do banco | Entrou em Minhas trilhas com 3 trilhas carregadas do banco | Passou |
| CT06 | US02 | Nova trilha sem título | Recusa e mostra campo obrigatório | Recusado com "Informe o título da trilha." | Passou |
| CT07 | US02 | Nova trilha com data-meta no passado (10/11/2026) | Recusa (RN02) | Recusado com "A data-meta deve ser futura." | Passou |
| CT08 | US02 | Nova trilha válida | Trilha salva com status "ativa" | Trilha gravada na tabela trilha com usuario_id do estudante e status "ativa" | Passou |
| CT09 | US03 | Buscar trilha por "Linux" | Mostra só a trilha de Linux | Busca por "Linux" retornou 1 trilha | Passou |
| CT10 | US03 | Filtro sem resultado (área Dados) | Mensagem de lista vazia | Mensagem "Nenhuma trilha encontrada" exibida | Passou |
| CT11 | Segurança | Busca com tentativa de SQL Injection (' OR 1=1 --) | Nenhum erro e nenhum dado extra | Texto tratado como busca comum, sem erro e sem vazar dados (0 resultados) | Passou |
| CT12 | US04 | Editar o título de uma trilha | Banco atualizado ao salvar | Título atualizado no banco e mensagem "Trilha atualizada." | Passou |
| CT13 | US06 | Etapa com 0 horas | Recusa (RN03) | Recusado com "As horas estimadas devem ser maiores que zero." | Passou |
| CT14 | US06 | Etapa com link sem http | Recusa (RN03) | Recusado com "O link deve começar com http:// ou https://." | Passou |
| CT15 | US06 | Adicionar duas etapas (uma com 2,5 h) | Etapas salvas ligadas à trilha | 2 etapas gravadas; "2,5" salvo como 2.5 h | Passou |
| CT16 | US06 | Editar horas de uma etapa | Banco atualizado | Horas alteradas de 2,5 para 4 no banco | Passou |
| CT17 | US07/US08 | Marcar etapa como concluída | Grava data de conclusão e recalcula o progresso | Etapa gravada como concluída em 2026-11-21; progresso passou para 50% | Passou |
| CT18 | US08 / RN04 | Concluir todas as etapas | Trilha passa para "concluída" | Com 2 de 2 etapas feitas (100%), status da trilha virou "concluida" | Passou |
| CT19 | US07 / RN04 | Desmarcar uma etapa de trilha concluída | Trilha volta para "ativa" | Ao desmarcar uma etapa, status voltou para "ativa" | Passou |
| CT20 | US08 / RN05 | Situação do prazo da trilha Cisco (25% feito, 61% do tempo) | Mostra "Em risco" | Progresso 25% com 61% do prazo decorrido: selo "Em risco" (amarelo) | Passou |
| CT21 | US06 | Excluir etapa (cancelar e depois confirmar) | Pede confirmação e só exclui ao confirmar | Pediu confirmação; ao cancelar manteve 2 etapas, ao confirmar ficou 1 | Passou |
| CT22 | RN07 / RN08 | Estudante tenta abrir trilha de outro usuário e a tela do admin | Acesso negado | Outro estudante não abre a trilha pela URL ("Trilha não encontrada") e não acessa o cadastro de certificações (403) | Passou |
| CT23 | US05 / RN06 | Excluir trilha com etapas | Pede confirmação; remove trilha e etapas | Confirmação "Excluir a trilha “AWS Cloud Practitioner — prova em abril” e..."; cancelando a trilha ficou; confirmando, trilha e etapas removidas (0 órfãs) | Passou |
| CT24 | US10 | Filtrar catálogo por "Só gratuitas" | Lista só as gratuitas | 3 certificações listadas, todas gratuitas | Passou |
| CT25 | US10 | Botão "Criar trilha" no catálogo | Abre a nova trilha com a certificação escolhida | Formulário de nova trilha já abriu com a certificação selecionada | Passou |
| CT26 | US09 | Admin cadastra certificação paga sem custo | Recusa | Recusado com "Para certificação paga, informe o custo (maior que zero)." | Passou |
| CT27 | US09 | Admin cadastra certificação paga com custo | Salva e lista no catálogo | Certificação gravada com custo 99,00 e aparece no catálogo | Passou |
| CT28 | US09 | Admin edita certificação para gratuita | Banco atualizado | Marcada como gratuita; custo limpo no banco | Passou |
| CT29 | US09 / RN08 | Admin exclui certificação usada em trilha | Bloqueia a exclusão | Exclusão bloqueada: "esta certificação é usada em uma ou mais trilhas" | Passou |
| CT30 | US09 | Admin exclui certificação sem uso | Remove após confirmação | Certificação sem uso removida após confirmar | Passou |

## Cobertura do CRUD

| Operação | Trilhas | Etapas | Certificações |
|---|---|---|---|
| Criar | CT06, CT07, CT08 | CT13, CT14, CT15 | CT26, CT27 |
| Listar / buscar | CT05, CT09, CT10, CT11 | CT17, CT20 | CT24, CT25 |
| Editar | CT12 | CT16, CT17, CT19 | CT28 |
| Excluir | CT23 | CT21 | CT29, CT30 |

## Bugs encontrados e correções

| Bug | Onde | Correção |
|---|---|---|
| Custo da certificação aparecia como "99" em vez de "R$ 99,00" no catálogo | `certificacoes.php`, `trilha_ver.php` | Criada a função `moeda()` em `src/helpers.php` para formatar valores em reais |
