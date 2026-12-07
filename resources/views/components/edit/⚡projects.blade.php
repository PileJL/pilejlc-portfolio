<?php

use App\Livewire\Concerns\EditsSortableRecords;
use App\Models\Project;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component
{
    use EditsSortableRecords;

    public ?string $name = null;
    public ?string $description = null;
    public ?string $link = null;

    protected function recordClass(): string
    {
        return Project::class;
    }

    protected function fields(): array
    {
        return ['name', 'description', 'link'];
    }

    protected function label(): string
    {
        return 'Project';
    }

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'link' => 'nullable|url|max:2048',
        ];
    }

    #[Computed]
    public function projects()
    {
        return Project::ordered()->get();
    }
};
?>

<flux:card class="space-y-4">
    <flux:heading class="text-xl font-extrabold!">Recent Projects</flux:heading>

    <form class="flex flex-col sm:flex-row gap-4 w-full pl-1 sm:items-start" wire:submit="save">
        <div class="flex-1">
            <flux:input wire:model="name" placeholder="FitGate" type="text" label="Name" />
        </div>
        <div class="flex-1">
            <flux:input wire:model="description" placeholder="Short description" type="text" label="Description" />
        </div>
        <div class="flex-1">
            <flux:input wire:model="link" placeholder="https://..." type="url" label="Link" />
        </div>
        <div class="flex gap-2 sm:self-end sm:mb-0.5">
            @if ($editingId)
                <flux:button wire:click="cancelEdit" variant="ghost">Cancel</flux:button>
            @endif
            <flux:button class="w-full sm:w-30" variant="primary" type="submit">{{ $editingId ? 'Update' : 'Add' }}</flux:button>
        </div>
    </form>

    <div class="space-y-2">
        <flux:heading class="text-lg font-semibold!">Existing Projects</flux:heading>
        <flux:text class="text-xs">Drag to reorder.</flux:text>

        <div class="grid grid-cols-1 gap-2" wire:sort="sort">
            @forelse ($this->projects as $project)
                <div wire:key="project-{{ $project->id }}" wire:sort:item="{{ $project->id }}">
                    <flux:card size="sm" @class([
                        'flex items-center gap-2 text-sm py-2 px-3 cursor-grab',
                        'ring-2 ring-accent' => $editingId === $project->id,
                    ])>
                        <flux:icon.bars-2 class="size-4 shrink-0 text-zinc-400" />
                        <div class="flex-1 min-w-0">
                            <flux:heading level="3" class="text-sm! font-semibold! truncate">{{ $project->name }}</flux:heading>
                            <flux:text class="text-xs truncate">{{ $project->description }}</flux:text>
                        </div>
                        <div class="flex items-center" wire:sort:ignore>
                            <flux:button size="xs" icon="pencil-square" variant="subtle" wire:click="edit({{ $project->id }})" />
                            <flux:modal.trigger name="delete-project-{{ $project->id }}">
                                <flux:button size="xs" icon="trash" variant="subtle" />
                            </flux:modal.trigger>
                        </div>
                    </flux:card>

                    <x-confirm-delete name="delete-project-{{ $project->id }}" title="Delete Project?"
                        :message="'Are you sure you want to delete '.$project->name.'?'"
                        action="delete({{ $project->id }})" />
                </div>
            @empty
                <flux:text class="text-xs italic">No existing projects</flux:text>
            @endforelse
        </div>
    </div>
</flux:card>
