<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;

class ProjectController extends Controller
{
    /**
     * GET /api/projects
     * Exibe uma listagem dos recursos (Projetos).
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index()
    {
        $projects = Project::withCount('tasks')->get();


        return ProjectResource::collection($projects);
    }

    /**
     * POST /api/projects
     * Criar projeto com validação.
     *
     * O Laravel executa as regras do StoreProjectRequest AUTOMATICAMENTE.
     * Se falhar, retorna 422 com os erros. Se passar, chega aqui.
     */
    public function store(StoreProjectRequest $request)
    {

        $project = Project::create($request->validated());

        return new ProjectResource($project);
    }
}
