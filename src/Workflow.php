<?php

namespace Uspdev\Workflow;

use Illuminate\Database\Eloquent\Collection;
use Spatie\Permission\Models\Permission;
use stdClass;
use App\Models\User;
use Uspdev\Forms\Facades\Forms;
use Uspdev\Forms\Form;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Uspdev\Forms\Models\FormDefinition;
use Uspdev\Forms\Models\FormSubmission;
use Symfony\Component\Workflow\Definition;
use Symfony\Component\Workflow\Transition;
use Uspdev\Workflow\Models\WorkflowObject;
use Uspdev\Workflow\Models\WorkflowDefinition;
use Symfony\Component\Workflow\Workflow as SymfonyWorkflow;
use Symfony\Component\Workflow\MarkingStore\MethodMarkingStore;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role;

class Workflow
{

    /**
     *  Retorna todas as definições de workflow persistidas no banco de dados
     * 
     *  @return Collection<int, WorkflowDefinition>
     */
    public static function obterTodosWorkflowDefinitions(): Collection
    {
        return WorkflowDefinition::all();
    }

    /**
     *  Retorna todas os objetos de workflow persistidos no banco de dados
     * 
     *  @return Collection<int, WorkflowObject>
     */
    public static function obterTodosWorkflowObjects(): Collection
    {
        return WorkflowObject::all();
    }

    /**
     * Recupera o workflow atrelado àquele objeto.
     * Busca pelo tipo do objeto e pelo id do mesmo, retornando null caso não encontre.
     * @param Model $model
     * @return ?WorkflowObject
     */
    public static function find(Model $model): ?WorkflowObject
    {
        return WorkflowObject::from($model);
    }

    /**
     * Carrega uma definição de workflow com nome e versão especificados
     * @param string $definitionName
     * @param mixed $version
     * @return ?WorkflowDefinition
     */
    public static function loadDefinition(string $definitionName, ?int $version = null): ?WorkflowDefinition
    {
        return WorkflowDefinition::_load($definitionName, $version);
    }

    /**
     * Inicia e retorna a instância de um workflow, a partir de sua definição (que deve estar 
     * publicada).
     * Atrela o objeto à um Model, que servirá para identificação do objeto.
     * Caso não encontre a definição ou o Model seja null, retorna null.
     * @param string $definitionName
     * @param Model $model
     * @return ?WorkflowObject
     */
    public static function start(string $definitionName, Model $model): ?WorkflowObject
    {
        $workflow_def = SELF::loadDefinition($definitionName);
        if(!isset($workflow_def,$model)) 
        {
            throw new \Exception("Workflow definition not found: $definitionName");
        }
        
        return WorkflowDefinition::createObject($definitionName, $model);
    }

    /**
     * Recupera os objetos de workflow cujo place atual contém uma role possuída pelo usuário
     * referenciado.
     * @param User $user
     * @return Collection<int, WorkflowObject>
     */
    public static function getUserRelatedObjects(User $user): Collection
    {
        return WorkflowObject::getUserRelated($user);
    }

    /**
     * Recupera os dados de um objeto de workflow, para exibição na interface
     * @param WorkflowObject $workflowObject
     * @return array{activities: \Illuminate\Support\Collection<int, array>, formSubmissions: \Illuminate\Support\Collection<int, FormSubmission>, forms: DTO\TransitionDefinition[], name: string, workflowDefinition: WorkflowDefinition, workflowObject: WorkflowObject, workflowsTransitions: array{all: \Illuminate\Support\Collection, allowed: \Illuminate\Support\Collection, currentState: array, enabled: \Illuminate\Support\Collection}}
     */
    public static function getObjectData(WorkflowObject $workflowObject)
    {
        return $workflowObject->getObjectData();
    }

}
