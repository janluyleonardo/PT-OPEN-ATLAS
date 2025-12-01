<?php

namespace App\Http\Controllers;

use App\Models\Project;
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
        $user = User::find($user);
        if ($user) {
            $tasks = Task::with(['project', 'user'])
                ->where('user_id', $user)
                ->get()
                ->map(function ($task) use ($user) {
                    $rateRelation = $user->projects()->where('project_id', $task->project_id)->first();
                    $rate = $rateRelation ? $rateRelation->pivot->rate : 0; // Tarifa predeterminada si no existe
                    $task->value = $task->hours * $rate;
                    return $task;
                });
        } else {
            $tasks = [];
        }
    }

    public function store(Request $request){
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'hours' => 'required|numeric|min:0.1',
            'project_id' => 'required|exists:projects,id',
            'user_id' => 'required|exists:users,id',
        ]);

        $task = Task::create($request->all());

        return response()->json($task, 201);
    }

    public function showProjectUsers(Project $project)
    {
        $usersWithRates = $project->users()->withPivot('rate')->get();

        return response()->json($usersWithRates);
    }

}
