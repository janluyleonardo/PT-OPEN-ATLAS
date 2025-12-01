<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\Task;

class TaskList extends Component
{
    public $userId;
    public $tasks = [];

    public function mount($userId)
    {
        $this->userId = $userId;
        $this->loadTasks();
    }

    public function loadTasks()
    {
        $user = User::find($this->userId);
        if ($user) {
            $this->tasks = Task::with(['project', 'user'])
                ->where('user_id', $this->userId)
                ->get()
                ->map(function ($task) use ($user) {
                    $rate = $user->projects()->where('project_id', $task->project_id)->first()->pivot->rate;
                    $task->value = $task->hours * $rate;
                    return $task;
                });
        }
    }

    public function render()
    {
        return view('livewire.task-list');
    }
}
