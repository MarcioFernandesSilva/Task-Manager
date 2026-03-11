<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

/**
 * Testes de Integração (Feature Tests) para a API de Projetos.
 *
 * Cobertura de testes inclui:
 * - Listagem de recursos (Projetos e Tarefas agrupadas)
 * - Criação com validação estrita (Form Requests)
 * - Atualização de status e prioridade
 * - Exclusão lógica (Soft Deletes)
 * - Aplicação de filtros dinâmicos (?status=&priority=)
 */
class ProjectApiTest extends BaseTestCase
{
    use RefreshDatabase;

    // ==========================================
    // TESTES DE LISTAGEM
    // ==========================================

    public function test_can_list_projects(): void
    {
        Project::factory(3)->create();

        $response = $this->getJson('/api/projects');

        $response->assertStatus(200);
        // Verifica se a estrutura padronizada pelo API Resource está presente
        $response->assertJsonCount(3, 'data');
    }

    public function test_projects_include_tasks_count(): void
    {
        $project = Project::factory()->create();
        Task::factory(4)->create(['project_id' => $project->id]);

        $response = $this->getJson('/api/projects');

        $response->assertStatus(200);
        // Verifica a inclusão do contador de relações via withCount()
        $response->assertJsonPath('data.0.tasks_count', 4);
    }

    public function test_can_list_project_tasks(): void
    {
        $project = Project::factory()->create();
        Task::factory(5)->create(['project_id' => $project->id]);

        $response = $this->getJson("/api/projects/{$project->id}/tasks");

        $response->assertStatus(200);
        $response->assertJsonCount(5, 'data');
    }

    // ==========================================
    // TESTES DE CRIAÇÃO (com validação)
    // ==========================================

    public function test_can_create_project(): void
    {
        $response = $this->postJson('/api/projects', [
            'name' => 'Projeto de Teste',
            'description' => 'Descrição do projeto',
        ]);

        $response->assertStatus(201);
        $response->assertJsonPath('data.name', 'Projeto de Teste');
        $this->assertDatabaseHas('projects', ['name' => 'Projeto de Teste']);
    }

    public function test_cannot_create_project_without_name(): void
    {
        // Simula submissão incompleta para testar rejeição do FormRequest
        $response = $this->postJson('/api/projects', [
            'description' => 'Sem nome',
        ]);

        $response->assertStatus(422); // Unprocessable Entity
        $response->assertJsonValidationErrors(['name']); // Erro no campo "name"
    }

    public function test_cannot_create_project_with_invalid_status(): void
    {
        // Verifica regra de validação 'in:' para o campo status
        $response = $this->postJson('/api/projects', [
            'name' => 'Teste',
            'status' => 'banana',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['status']);
    }

    public function test_can_create_task(): void
    {
        $project = Project::factory()->create();

        $response = $this->postJson("/api/projects/{$project->id}/tasks", [
            'title' => 'Minha Tarefa',
            'priority' => 'high',
        ]);

        $response->assertStatus(201);
        $response->assertJsonPath('data.title', 'Minha Tarefa');
        $response->assertJsonPath('data.priority', 'high');
    }

    public function test_cannot_create_task_without_title(): void
    {
        $project = Project::factory()->create();

        $response = $this->postJson("/api/projects/{$project->id}/tasks", [
            'description' => 'Sem título',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['title']);
    }

    // ==========================================
    // TESTES DE ATUALIZAÇÃO E EXCLUSÃO
    // ==========================================

    public function test_can_update_task_status(): void
    {
        $task = Task::factory()->create(['status' => 'todo']);

        $response = $this->patchJson("/api/tasks/{$task->id}", [
            'status' => 'done',
        ]);

        $response->assertStatus(200);
        $response->assertJsonPath('data.status', 'done');

        // Confirma persistência da alteração no banco de dados
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'status' => 'done']);
    }

    public function test_cannot_update_task_with_invalid_status(): void
    {
        $task = Task::factory()->create();

        $response = $this->patchJson("/api/tasks/{$task->id}", [
            'status' => 'invalido',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['status']);
    }

    public function test_can_delete_task(): void
    {
        $task = Task::factory()->create();

        $response = $this->deleteJson("/api/tasks/{$task->id}");

        $response->assertStatus(204);
        // Verifica se o registro sofreu exclusão lógica (deleted_at preenchido)
        $this->assertSoftDeleted('tasks', ['id' => $task->id]);
    }

    // ==========================================
    // TESTES DE FILTROS
    // ==========================================

    public function test_can_filter_tasks_by_status(): void
    {
        $project = Project::factory()->create();
        Task::factory(3)->create(['project_id' => $project->id, 'status' => 'todo']);
        Task::factory(2)->create(['project_id' => $project->id, 'status' => 'done']);

        // Filtra requisição apenas para tarefas com status 'todo'
        $response = $this->getJson("/api/projects/{$project->id}/tasks?status=todo");

        $response->assertStatus(200);
        $response->assertJsonCount(3, 'data');
    }

    public function test_can_filter_tasks_by_priority(): void
    {
        $project = Project::factory()->create();
        Task::factory(2)->create(['project_id' => $project->id, 'priority' => 'high']);
        Task::factory(4)->create(['project_id' => $project->id, 'priority' => 'low']);

        // Filtra requisição apenas para tarefas com prioridade 'high'
        $response = $this->getJson("/api/projects/{$project->id}/tasks?priority=high");

        $response->assertStatus(200);
        $response->assertJsonCount(2, 'data');
    }
}
