<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prioridad extends Model
{
    protected $table = 'prioridades';

    protected $fillable = ['prioridad'];

    public function tareas()
    {
        return $this->hasMany(Tarea::class, 'prioridad_id');
    }
}