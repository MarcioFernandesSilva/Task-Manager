<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * GET /api/projects/{project}/tasks
     * Exibe a listagem de tarefas pertencentes a um projeto específico,
     * aceitando parâmetros opcionais de filtro na requisição.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Project  $project
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(Request $request, Project $project)
    {
        $query = $project->tasks();


        $query->when($request->query('status'), function ($q, $status) {
            $q->where('status', $status);
        });

        $query->when($request->query('priority'), function ($q, $priority) {
            $q->where('priority', $priority);
        });

        return TaskResource::collection($query->get());
    }

    /**
     * POST /api/projects/{project}/tasks
     * Armazena uma nova tarefa associada a um projeto específico no banco de dados.
     *
     * @param  \App\Http\Requests\StoreTaskRequest  $request
     * @param  \App\Models\Project  $project
     * @return \App\Http\Resources\TaskResource
     */
    public function store(StoreTaskRequest $request, Project $project)
    {
        $task = $project->tasks()->create($request->validated());

        return new TaskResource($task);
    }

    /**
     * PATCH /api/tasks/{task}
     * Atualizar tarefa com validação.
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        $task->update($request->validated());

        return new TaskResource($task);
    }

    /**
     * DELETE /api/tasks/{task}
     * Remove (Soft Delete) um recurso específico (Tarefa) do armazenamento.
     *
     * @param  \App\Models\Task  $task
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Task $task)
    {
        $task->delete();

        return response()->json(null, 204);
    }
}
