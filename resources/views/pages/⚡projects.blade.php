<?php

use App\Models\Project;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component
{
    #[Computed]
    public function projects()
    {
        return Project::ordered()->get();
    }
};
?>

<div class="space-y-4">
    {{-- header --}}
    <div class="flex gap-4 items-center">
        {{-- back button --}}
        <a wire:navigate href="{{ route('main') }}" class="flex w-fit rounded-md border border-accent/5 px-3 py-1 hover:bg-accent hover:text-accent-foreground shadow-xs">
            <flux:icon.arrow-long-left class="size-7"/>
        </a>
        {{-- header text --}}
        <flux:heading class="font-black! text-xl!" level="2">Projects</flux:heading>
    </div>

    {{-- project list --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        @forelse ($this->projects as $project)
            <x-project-card :project="$project" wire:key="project-{{ $project->id }}" />
        @empty
            <flux:text>No projects yet.</flux:text>
        @endforelse
    </div>
</div>
