<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * FORM REQUEST — Validação para PATCH /api/tasks/{task}
 *
 * "sometimes" = só valida o campo SE ele foi enviado.
 * Assim o frontend pode enviar só { "status": "done" } sem precisar enviar
 * todos os campos da tarefa.
 */
class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|string|in:todo,in_progress,done',
            'priority' => 'sometimes|string|in:low,medium,high',
            'due_date' => 'nullable|date',
        ];
    }
}
