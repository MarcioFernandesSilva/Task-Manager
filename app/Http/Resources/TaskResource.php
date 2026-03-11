<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * API RESOURCE — Formata a resposta JSON da Tarefa
 */
class TaskResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'project_id' => $this->project_id,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
            'priority' => $this->priority,
            'due_date' => $this->due_date?->toDateString(), // Formata como "2026-03-15" (sem hora)
            // Campo calculado: verifica se a tarefa está atrasada
            // Atrasada = tem due_date no passado E status não é "done"
            'is_overdue' => $this->due_date && $this->due_date->isPast() && $this->status !== 'done',
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
