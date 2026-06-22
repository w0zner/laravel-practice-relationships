<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Practica Laravel usando Volt</title>
    @livewireStyles()
</head>
<body>
    <div style="max-width: 800px; margin: 40px auto;">
        <h1>Panel de Control de Proyectos</h1>
        
        {{-- @livewire('project-manager', ['projectId' => $project->id]) --}}
        @livewire('project-manager', ['project'=>$project])
    </div>

    @livewireScripts
</body>
</html>