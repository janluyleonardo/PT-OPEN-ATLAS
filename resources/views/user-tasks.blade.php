<!DOCTYPE html>
<html>
<head>
    <title>Tareas del Usuario</title>
    @livewireStyles
</head>
<body>
    <h1>Tareas del Usuario {{ $userId }}</h1>
    @livewire('task-list', ['userId' => $userId]) <!-- Incluye el componente Livewire -->
    @livewireScripts
</body>
</html>
