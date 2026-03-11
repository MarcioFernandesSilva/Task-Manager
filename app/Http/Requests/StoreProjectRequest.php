<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * FORM REQUEST — Validação para POST /api/projects
 *
 * Se a validação falhar, o Laravel retorna 422 (Unprocessable Entity)
 * automaticamente com as mensagens de erro em JSON.
 */
class StoreProjectRequest extends FormRequest
{
    /**
     * Autorização
     * Como não temos auth, retornamos true (todos podem).
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Regras de validação.
     * - required = obrigatório
     * - string = deve ser texto
     * - max:255 = máximo 255 caracteres
     * - nullable = pode ser vazio/null
     * - in:active,archived = só aceita esses valores
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|string|in:active,archived',
        ];
    }
}
