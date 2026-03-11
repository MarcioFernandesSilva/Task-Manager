<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory;

    // Quais campos podem ser preenchidos via código (proteção contra injeção)
    protected $fillable = [
        'name',
        'description',
        'status',
    ];

    /**
     * Obtém as tarefas associadas a este projeto.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}
