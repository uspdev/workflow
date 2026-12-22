# Classes e métodos

----------------------------------------------------
## class Workflow

* Métodos de busca retornam null quando não houver correspondência.

### Métodos

```php
Workflow::start(string $workflowName, Model $model): WorkflowObject
```
* Cria uma nova instância do workflow para o modelo informado, posicionando-a nos estados definidos em `initial_places`.
---
```php
Workflow::find(Model $model): ?WorkflowObject
```
* Retorna a instância de workflow associada ao modelo informado.
---
```php
Workflow::loadDefinition(string $name, ?int $version = null): WorkflowDefinition
```
* Retorna a definição de um workflow. Se `$version` não for informado, retorna a versão publicada do workflow.
---
```php
Workflow::getAllDefs(): Collection
```
* Retorna todas as definições de workflow persistidas
---
```php
Workflow::getAllObjs(): Collection
```
* Retorna todos os objetos de workflow persistidos

----------------------------------------------------

## class WorkflowDefinition extends Model

* Métodos de busca retornam null quando não houver correspondência.

### Métodos

```php
$workflowDef->place(string $name): array
```
* Retorna dados do place com o nome fornecido.
---
```php
$workflowDef->transition(string $name): array
```
* Retorna dados de uma transition referenciada pelo nome
---
```php
$workflowDef->verifyRole(string|array $roleNames, User $user): bool
```
* Verifica se aquele usuário possui as roles referenciadas no primeiro parâmetro, via array (ou string se for uma role única)
---
```php
$workflowDef->getRelatedObjects(): Collection
```
* Recupera os objetos daquela definição
---
```php
$workflowDef->publish()
```
* Publica a definição
---
```php
$workflowDef->draft()
```
* Coloca a definição em draft
---
```php
$workflowDef->archive()
```
* Arquiva a definição
---
```php
$workflowDef->isArchived(): bool
```
* Verifica se a definição está arquivada
---
```php
$workflowDef->getDefinitionData(): WorkflowDefinitionData
```
* Recupera a DTO da definição
---
```php
$workflowDef->places(): Collection
```
* Retorna uma coleção com a DTO de todos os places da definição
---
```php
$workflowDef->transitions(): Collection
```
* Retorna uma coleção com a DTO de todos as transitions da definição
---
```php
$workflowDef->transitionsFromPlace(string $placeName): Collection
```
* Retorna uma coleção com a DTO das transições relacionadas ao place especificado

----------------------------------------------------
## class WorkflowObject extends Model

* Métodos de busca retornam null quando não houver correspondência.

### Métodos


```php
$workflowObj->transitions(): array
```
* Retorna um array com as DTOs de todas as transições habilitadas
---
```php
$workflowDef->can(string $transitionName, ?User $user): bool
```
* Verifica se o usuário pode executar esta transição, referenciada pelo nome;
---

```php
$workflowObj->model(): Model
```
* Retorna o objeto do Model que o objeto está atrelado
---

```php
$workflowObj->definition
```
* Relacionamento `BelongsTo` com sua definição, podendo acessá-la através dessa sintaxe.
---

```php
$workflowObj->getHistory(): Collection
```
* Retorna uma coleção com o histórico de estados do workflow, ordenado pelo ID (e, portanto, ordenado pela data)
---
```php
$workflowObj->getCurrentState(): array
```
* Retorna os places atuais do workflow
---
```php
$workflowObj->setCurrentState(string|array $state)
```
* Atualiza o estado atual do workflow
---
```php
$workflowObj->currentPlaces(): Collection
```
* Retorna a DTO dos places atuais do objeto
---
```php
$workflowObj->enabledTransitions(): Collection
```
* Retorna a DTO das transições habilitadas.
---
```php
$workflowObj->apply(string $transitionName, array $inputData, ?User $user): bool
```
* Aplica a transição, validando-a, executando-a, notificando a quem precisa ser notificado e resolvendo os retornso (se necessário).