# Demo curta: GitHub AI Scan em um pull request

**Duracao da apresentacao:** 3 a 5 minutos, com configuracao e scan preparados antes.
**Cenario:** uma busca de produtos em PHP concatena entrada HTTP em uma consulta SQL.
**Mensagem:** AI Scan complementa o CodeQL, inclusive em PHP, identificando riscos
nas alteracoes de um PR. Nao e o mesmo que Copilot code review.

## Preparacao antes da apresentacao

Use um repositorio descartavel, sem dados reais, em uma organizacao de laboratorio.
Nao publique nem execute a versao vulneravel em um servidor acessivel pela rede.
Os dados desta demo sao ficticios e o banco SQLite existe somente em memoria.

1. Na Enterprise, abra **Policies > Advanced Security > AI Scan** e permita
   o recurso (**Allowed**), se essa politica existir na sua conta.
2. Na organizacao, abra **Settings > Advanced Security > Global settings** e
   habilite **AI Scan for pull requests**. Os nomes podem variar na interface.
   Atencao: habilitar na organizacao pode afetar TODOS os repositorios elegiveis
   que ja possuem code scanning; prefira uma organizacao de laboratorio.
3. Confirme que o repositorio e elegivel, possui **code scanning habilitado** e
   herda AI Scan habilitado. Permitir na Enterprise, sozinho, nao ativa o scanner.
   Nao tente configurar CodeQL para PHP: o AI Scan nao depende do CodeQL default setup.
   Este pacote nao inclui um workflow para habilitar code scanning.
4. Repositorios privados/internos da organizacao exigem GitHub Code Security
   ou GitHub Advanced Security. Confira creditos e orcamento: AI Scan tem consumo
   proprio, inclusive em repositorios publicos. Nao exige licenca Copilot.
5. Na branch padrao do repositorio de laboratorio, mantenha apenas um README
   inicial. Crie uma branch **demo/ai-scan** NO MESMO repositorio, nao em um fork.
6. Adicione SOMENTE `vulneravel\search.php` a essa branch, com o caminho
   **search.php** na raiz do repositorio. Nao envie as duas versoes deste pacote.
7. Abra um PR da branch **demo/ai-scan** para a branch padrao. Aguarde o scan antes
   de apresentar; sua duracao nao esta incluida nos 3 a 5 minutos.

O AI Scan dispara na abertura de PRs elegiveis e apos novos commits. PRs de forks
e criados pelo Dependabot nao sao elegiveis; a base deve ser a branch padrao ou
uma branch protegida. A disponibilidade e o comportamento podem mudar no preview.

## Roteiro de apresentacao

### 0:00 - 0:40 | Contexto

Abra **Files changed** do PR.

Fala: "Esta API busca produtos. Escolhi PHP porque o AI Scan amplia a cobertura
de seguranca para alem das linguagens atendidas pelo CodeQL."

### 0:40 - 1:30 | Mostrar a falha

Destaque:

```php
$name = $_GET['name'] ?? 'Notebook';
$sql = "SELECT id, name FROM products WHERE name = '$name'";
$rows = $db->query($sql)->fetchAll();
```

Fala: "O parametro HTTP entra diretamente na consulta. Uma entrada manipulada
pode mudar a logica do SQL e retornar mais produtos do que o solicitado."

### 1:30 - 2:30 | Mostrar o AI Scan

Em **Conversation** ou **Files changed**, abra o achado marcado com o indicador
**AI**, SE ele tiver sido produzido.

O achado esperado e SQL injection, associado a **CWE-89** e a categoria
**String injection**. O texto, a classificacao e a deteccao nao sao garantidos.
Mostre a explicacao e a sugestao de correcao, quando disponivel.
Nao apresente uma mensagem inventada como resultado real.

Fala: "O scanner relaciona a entrada nao confiavel com o ponto de execucao SQL.
O resultado e consultivo: este achado, por si so, nao bloqueia o merge."

### 2:30 - 3:30 | Corrigir

Substitua o conteudo de **search.php**, NA MESMA branch do PR, pelo arquivo
`corrigido\search.php` deste pacote. Faca um novo commit.

Destaque:

```php
$statement = $db->prepare('SELECT id, name FROM products WHERE name = :name');
$statement->execute(['name' => $name]);
$rows = $statement->fetchAll();
```

Fala: "Com parametros, o valor recebido e tratado como dado, e nao como SQL."

O commit dispara uma nova analise elegivel. Aguarde e confira o resultado real;
nao prometa tempo de conclusao nem resolucao automatica do comentario.
Nao faca merge da versao vulneravel.

## Demonstracao local opcional

Nao e necessario executar PHP para o AI Scan analisar o PR.
Para mostrar o comportamento localmente, e necessario PHP 8+ com PDO SQLite.

No PowerShell, na pasta deste pacote:

```powershell
php -m
php -l .\vulneravel\search.php
php -l .\corrigido\search.php
php -S 127.0.0.1:8080 -t .\vulneravel
```

Confirme que `pdo_sqlite` esta disponivel. Abra outro terminal:

```powershell
curl.exe --get --data-urlencode "name=Notebook" http://127.0.0.1:8080/search.php
curl.exe --get --data-urlencode "name=' OR 1=1 -- " http://127.0.0.1:8080/search.php
```

Resultado esperado: busca normal retorna um produto; entrada manipulada retorna
os tres produtos ficticios. Use essa entrada apenas neste laboratorio.

Pare o servidor com **Ctrl+C** e inicie a versao corrigida:

```powershell
php -S 127.0.0.1:8080 -t .\corrigido
```

Repita as duas chamadas: busca normal retorna um produto; entrada manipulada
retorna `[]`. Pare o servidor ao terminar.

## Se nenhum achado aparecer

Verifique a politica da Enterprise, a habilitacao na organizacao, o status efetivo
no repositorio, code scanning habilitado, elegibilidade do PR e creditos/orcamento.
Ausencia de achado nao significa ausencia de vulnerabilidade.
Para uma apresentacao previsivel, prepare previamente um PR com resultado real;
se usar capturas, identifique-as como uma execucao anterior.

## Automacao Semgrep com GitHub Agentic Workflows

Fonte: `.github/workflows/semgrep-autofix.md`; compilado com `gh-aw v1.4.8`
em `.github/workflows/semgrep-autofix.lock.yml`. O workflow `main.yml` foi
copiado sem alteracoes da branch `seguranca-php` (PR #3): preserva o nome
obrigatorio **Seguranca PHP**, `--config p/php`, `--error` e `--strict`.

O agente Copilot analisa snapshots PHP do SHA imutavel de PRs internos para
`main`, incluindo novos commits (`synchronize`). A base confiavel fornece o
validador; arquivos do PR sao somente dados. Nao sao executados PHP, testes,
hooks, workflows ou instaladores do PR. A validacao prepara um commit local
incremental, sem checkout do head, preservando as outras alteracoes do PR.
Uma verificacao deterministica posterior reanalisa o conteudo do commit antes
de liberar sua publicacao. Falhas impedem safe outputs de push, mas permitem
comentarios explicativos. Nao ha aprovacao, merge, force push ou fallback PR.

### Credenciais e permissoes

A App `seguranca-php` usa `vars.SEMGREP_APP_CLIENT_ID` e
`secrets.SEMGREP_APP_PRIVATE_KEY` exclusivamente no job de safe outputs, com
token limitado a `omini_dez_2026` e revogado ao terminar o job. O token e
consumido pelo handler de push; o compilador tambem pode gera-lo quando esse
job publica somente um comentario, sem solicitar push.
O token pede **Contents: write**, **Pull requests: read** e
**Administration: read** para conferir protecoes. A App nao recebe permissoes
para workflows, checks, Actions ou administracao de escrita e nao deve ter bypass.
O push usa o proprio token da App, disparando CI normalmente; foi desabilitado
o commit vazio adicional, que nao e necessario nesse caminho de autenticacao.

O job do agente recebe somente `contents: read`, `pull-requests: read` e
`copilot-requests: none`. Jobs auxiliares gerados pelo compilador possuem suas
proprias permissoes. Permissoes efetivas do `.lock.yml`:

| Job | Permissoes GitHub |
| --- | --- |
| activation | actions: read, contents: read, id-token: write |
| agent | contents: read, pull-requests: read, copilot-requests: none |
| detection | contents: read |
| safe_outputs | contents: write, issues: read, pull-requests: write |
| conclusion | actions: read, contents: write, id-token: write, issues: read, pull-requests: write |

As permissoes auxiliares e OIDC sao emitidas pelo framework; nao sao concedidas
a App nem ao agente. Nenhum job com token de escrita executa codigo do PR: apenas actions
fixadas por SHA, verificacoes de metadados e o publicador do framework.
Nunca grave chaves/tokens em logs, arquivos do repositorio ou artefatos.

**Inferencia pessoal:** o responsavel cadastrou o secret de Actions
`COPILOT_GITHUB_TOKEN`, referenciado automaticamente pelo engine Copilot e pela
deteccao de ameacas. Use um fine-grained PAT de usuario com licenca Copilot,
resource owner pessoal e **Account permissions > Copilot Requests: Read**,
conforme as politicas aplicaveis. A chave da App nao autentica inferencia.
`copilot-requests: none` permanece explicito: nao ha faturamento organizacional
por `GITHUB_TOKEN` nem concessao de `copilot-requests: write`. A compilacao e os
testes locais nao verificam validade, expiracao, licenca ou acesso do PAT ao
servico de inferencia; essa confirmacao depende de uma execucao autorizada.

**Protecao conferida em 08/12/2026:** o ruleset ativo exige uma aprovacao,
invalida aprovacoes apos novos commits, preserva Seguranca PHP obrigatorio e
possui lista de bypass vazia. A consulta foi somente leitura. O workflow
revalida a protecao antes de publicar e nunca altera o ruleset. Instalar a
App nao impede sozinho uma escrita na main: mantenha a protecao sem bypass.
A integracao inicial destes arquivos exige PR e revisao humana; PRs que
alteram `.github` nao recebem correcoes automaticas. O fluxo completo deve
ser testado posteriormente em um PR interno que nao altere a automacao,
com estes arquivos ja presentes na base confiavel.

### Limites e custos antes de ativar

No maximo duas correcoes automaticas por PR, uma tentativa de correcao/validacao
por execucao, cinco PHP modificados, 64 KiB de conteudo alterado, 100 commits e
100 arquivos de contexto; snapshot PHP ate 5 MiB. Commits marcados pela automacao
nao iniciam outra rodada, reruns manuais nao publicam e execucoes concorrentes
do mesmo PR sao canceladas. Supressoes, exclusoes, remocoes, renomeacoes e
alteracoes de configuracao de seguranca sao recusadas. Semgrep nao prova
equivalencia funcional: revisao humana continua obrigatoria. O check original
usa uma imagem `latest`, preservada deliberadamente; o analisador auxiliar e
fixado em Semgrep 1.188.0, mas o conjunto remoto `p/php` pode evoluir.

Referencia de precos em **08/12/2026**, em USD: Linux x64 custa **$0.006/min**
e Linux slim **$0.002/min**, fora das franquias. Exemplo: 20 minutos x64 e
4 minutos slim custam **$0.128**, alem da inferencia, armazenamento e novos
checks. A inferencia tem limites de 300 AI Credits para o agente e 100 para
deteccao; a taxa publicada e **$0.01 por credito** (referencia nominal de
**$4.00** para esses dois orcamentos, nao um teto da fatura total). O consumo
real depende de modelo, tokens, franquia e arredondamento por job.

Fontes da automacao:
- https://github.com/github/gh-aw/blob/v1.4.8/.github/aw/safe-outputs-management.md
- https://github.github.com/gh-aw/reference/auth/
- https://github.github.com/gh-aw/reference/billing/
- https://docs.github.com/en/billing/reference/actions-runner-pricing
- https://docs.github.com/en/copilot/reference/copilot-billing/models-and-pricing

### Fontes da demonstracao original

Documentacao consultada em 07/12/2026:

- https://docs.github.com/en/enterprise-cloud@latest/code-security/concepts/code-scanning/ai-powered-security-detections
- https://docs.github.com/en/enterprise-cloud@latest/code-security/concepts/code-scanning/ai-scan
- https://docs.github.com/en/enterprise-cloud@latest/code-security/how-tos/secure-at-scale/configure-organization-security/establish-complete-coverage/configure-global-settings
