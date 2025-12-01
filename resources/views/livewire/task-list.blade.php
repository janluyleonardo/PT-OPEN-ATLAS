<div>
    @if(count($this->tasks) > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>Tarea</th>
                    <th>Proyecto</th>
                    <th>Horas</th>
                    <th>Valor</th>
                </tr>
            </thead>
            <tbody>
                @foreach($this->tasks as $task)
                <tr>
                    <td>{{ $task->title }}</td>
                    <td>{{ $task->project->name }}</td>
                    <td>{{ $task->hours }}</td>
                    <td>${{ number_format($task->value, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No hay tareas para este usuario.</p>
    @endif
</div>
