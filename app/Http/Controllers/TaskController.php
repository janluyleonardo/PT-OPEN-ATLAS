<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Obtener el listado de tareas de un usuario, con su proyecto y valor.
     */
    public function index(User $user)
    {
        // Obtener las tareas del usuario con los detalles del proyecto
        $tasks = Task::with(['project', 'user'])
            ->where('user_id', $user->id)
            ->get()
            ->map(function ($task) use ($user) {
                // Obtener la tarifa del usuario para este proyecto
                $rate = $user->projects()->where('project_id', $task->project_id)->first()->pivot->rate;
                // Calcular el valor de la tarea (horas * tarifa)
                $task->value = $task->hours * $rate;
                return $task;
            });

        return response()->json($tasks);
    }
}
