<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Popula o banco com Projetos teste (cada projeto associado a 5 ~ 10 tarefas aleatórias)
        Project::factory(5)->create()->each(function ($project) {
            Task::factory(rand(5, 10))->create([
                'project_id' => $project->id,  // Associa as tarefas a ESTE projeto
            ]);
        });
    }
}
