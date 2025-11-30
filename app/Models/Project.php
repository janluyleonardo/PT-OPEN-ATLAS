<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'name',
        'description',
        'user_id',
    ];
    // Relación muchos-a-muchos con usuarios (con tarifa)
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_project_rates')
                    ->withPivot('rate')
                    ->withTimestamps();
    }

    // Relación uno-a-muchos con tareas
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    // Relación con el creador del proyecto
    public function creator()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
