<?php

namespace Uspdev\Workflow\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \Illuminate\Database\Eloquent\Collection obterTodosWorkflowDefinitions()
 * @method static \Illuminate\Database\Eloquent\Collection obterTodosWorkflowObjects()
 * @method static \Uspdev\Workflow\Models\WorkflowObject|null find(\Illuminate\Database\Eloquent\Model $model)
 * @method static \Uspdev\Workflow\Models\WorkflowDefinition|null loadDefinition(string $definitionName, ?int $version = null)
 * @method static \Uspdev\Workflow\Models\WorkflowObject|null start(string $definitionName, \Illuminate\Database\Eloquent\Model $model)
 * @method static \Illuminate\Database\Eloquent\Collection getUserRelatedObjects(\App\Models\User $user)
 * @method static array getObjectData(\Uspdev\Workflow\Models\WorkflowObject $workflowObject)
 *
 * @see \Uspdev\Workflow\Workflow
 */
class Workflow extends Facade
{
    protected static function getFacadeAccessor()
    {
        return \Uspdev\Workflow\Workflow::class;
    }
}