<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// ==========================================
// ROTAS DE PROJETOS
// ==========================================

// GET /api/projects → listar todos os projetos
Route::get('/projects', [ProjectController::class, 'index']);

// POST /api/projects → criar um projeto novo
Route::post('/projects', [ProjectController::class, 'store']);

// ==========================================
// ROTAS DE TAREFAS (dentro de um projeto)
// ==========================================

// GET /api/projects/{project}/tasks → listar tarefas de um projeto
Route::get('/projects/{project}/tasks', [TaskController::class, 'index']);

// POST /api/projects/{project}/tasks → criar tarefa num projeto
Route::post('/projects/{project}/tasks', [TaskController::class, 'store']);

// PATCH /api/tasks/{task} → atualizar status/prioridade de uma tarefa
Route::patch('/tasks/{task}', [TaskController::class, 'update']);

// DELETE /api/tasks/{task} → deletar uma tarefa (soft delete)
Route::delete('/tasks/{task}', [TaskController::class, 'destroy']);
