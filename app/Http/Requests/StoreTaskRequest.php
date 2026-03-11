<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * FORM REQUEST — Validação para POST /api/projects/{project}/tasks
 *
 */
class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Regras de validação para criar uma tarefa.
     *
     * Regras:
     * - in:todo,in_progress,done = só aceita esses 3 valores
     * - date = deve ser uma data válida (YYYY-MM-DD)
     * - after_or_equal:today = a data deve ser hoje ou no futuro
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|string|in:todo,in_progress,done',
            'priority' => 'nullable|string|in:low,medium,high',
            'due_date' => 'nullable|date|after_or_equal:today',
        ];
    }
}
