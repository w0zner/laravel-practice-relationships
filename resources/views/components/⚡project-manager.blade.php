<?php

use Livewire\Component;
use App\Models\Developer;

new class extends Component
{
    public $project;

    public function attachProject($devId) {
        if(!$this->project->developers()->where('developer_id', $devId)->exists()){
            $this->project->developers()->attach($devId);
        }
    }

    public function detachProject($devId) {
        $this->project->developers()->detach($devId);
    }

    public function toggleProject($devId) {
        $this->project->developers()->toggle($devId);
    }

    public function syncReset() {
        $this->project->developers()->sync([1]);
    }

    public function rendering($view)
    {
        $view->with([
            'allDevelopers' => Developer::all(),
        ]);
    }
};
?>

<div style="font-family: sans-serif; padding: 20px; border: 1px solid #ccc; border-radius: 5px;">
    <h2>Proyecto actual: <strong>{{$project->name}}</strong></h2>

    <div style="margin-bottom: 20px;">
        <button wire:click="syncReset" style="background-color: #ffc107; padding: 5px 10px; cursor: pointer;">
            Resetear y Sincronizar (Solo ID 1)
        </button>
    </div>

    <h3>Desarrolladores y Acciones</h3>
    <table border="1" cellpadding="8" style="border-collapse: collapse; width: 100%;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Estado en Proyecto</th>
                <th>Acciones Directas</th>
                <th>Alternar (Toggle)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($allDevelopers as $developer)
                @php
                    $isAsigned=$project->developers->contains($developer->id);
                @endphp
                <tr>
                    <td>
                        {{ $developer->id }}
                    </td>
                    <td>
                        {{ $developer->name }}
                    </td>
                    <td style="text-align: center;">
                        @if ($isAsigned)
                            <span style="color: green; font-weight: bold;">Asignado ✅</span>
                        @else
                            <span style="color: gray;">No asignado</span>
                        @endif
                    </td>
                    <td style="text-align: center;">
                        @if(!$isAsigned)
                            <button wire:click="attachProject({{ $developer->id }})">Asignar</button>
                        @else
                            <button wire:click="detachProject({{ $developer->id }})" style="background: red; color:antiquewhite">Deasignar</button>
                        @endif
                    </td>
                    <td>
                        <button wire:click="toggleProject({{ $developer->id }})">toggle</button>
                    </td>

                </tr>
            @endforeach
        </tbody>
    </table>

</div>