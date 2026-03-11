<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Cada task precisa de um project_id. O Factory pode criar um Project automaticamente
            // se não for informado. Mas no Seeder passo o project_id manualmente.
            'project_id' => Project::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),

            // Escolhe aleatoriamente entre os 3 status possíveis
            'status' => fake()->randomElement(['todo', 'in_progress', 'done']),

            // Escolhe aleatoriamente entre as 3 prioridades
            'priority' => fake()->randomElement(['low', 'medium', 'high']),

            // Gera uma data entre 7 dias atrás e 30 dias no futuro
            // Algumas vão ficar no passado (overdue/atrasadas)
            'due_date' => fake()->dateTimeBetween('-7 days', '+30 days'),
        ];
    }
}
