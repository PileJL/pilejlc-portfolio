<?php

use App\Livewire\Concerns\EditsSortableRecords;
use App\Models\Experience;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component
{
    use EditsSortableRecords;

    public ?string $job_title = null;
    public ?string $time_rendered = null;
    public ?string $employment_type = null;
    public ?string $company_name = null;
    public ?string $company_website = null;
    public ?string $description = null;

    protected function recordClass(): string
    {
        return Experience::class;
    }

    protected function fields(): array
    {
        return ['job_title', 'time_rendered', 'employment_type', 'company_name', 'company_website', 'description'];
    }

    protected function label(): string
    {
        return 'Experience';
    }

    protected function rules(): array
    {
        return [
            'job_title' => 'required|string|max:255',
            'time_rendered' => 'required|string|max:255',
            'employment_type' => 'nullable|string|max:255',
            'company_name' => 'required|string|max:255',
            'company_website' => 'nullable|url|max:255',
            'description' => 'nullable|string',
        ];
    }

    #[Computed]
    public function experiences()
    {
        return Experience::ordered()->get();
    }
};
?>

<flux:card class="space-y-4">
    <flux:heading class="text-xl font-extrabold!">Experiences</flux:heading>

    <form class="space-y-4 pl-1" wire:submit="save">
        <div class="flex flex-col md:flex-row gap-4 w-full">
            <div class="flex-1">
                <flux:input wire:model="job_title" placeholder="Chief Executive Officer" type="text" label="Job Title" />
            </div>
            <div class="flex-1">
                <flux:input wire:model="time_rendered" placeholder="Jan 2027 - Present" type="text" label="Time Rendered" />
            </div>
            <div class="flex-1">
                <flux:input wire:model="employment_type" placeholder="Full-time" type="text" label="Employment Type" />
            </div>
        </div>
        <div class="flex flex-col md:flex-row gap-4 w-full">
            <div class="flex-1">
                <flux:input wire:model="company_name" placeholder="Aicos" type="text" label="Company Name" />
            </div>
            <div class="flex-1">
                <flux:input wire:model="company_website" placeholder="https://sample.com" type="url" label="Company Website" />
            </div>
        </div>
        <flux:textarea wire:model="description" label="Description" placeholder="Description..." />
        <div class="flex gap-2">
            @if ($editingId)
                <flux:button class="flex-1" wire:click="cancelEdit" variant="filled">Cancel</flux:button>
            @endif
            <flux:button class="flex-1" variant="primary" type="submit">{{ $editingId ? 'Update' : 'Add' }}</flux:button>
        </div>
    </form>

    <div class="space-y-2">
        <flux:heading class="text-lg font-semibold!">Existing Experiences</flux:heading>
        <flux:text class="text-xs">Drag to reorder.</flux:text>

        <div class="grid grid-cols-1 gap-2" wire:sort="sort">
            @forelse ($this->experiences as $exp)
                <div wire:key="experience-{{ $exp->id }}" wire:sort:item="{{ $exp->id }}">
                    <flux:card size="sm" @class([
                        'flex items-center gap-2 py-1 px-3 hover:bg-accent/5 cursor-grab select-none',
                        'ring-2 ring-accent' => $editingId === $exp->id,
                    ])>
                        <flux:icon.bars-2 class="size-4 shrink-0 text-zinc-400" />
                        <x-experience-item class="flex-1 min-w-0 mx-0!" :title="$exp->job_title"
                            :employmentType="$exp->employment_type" :company="$exp->company_name"
                            :date="$exp->time_rendered" />
                        <div class="flex items-center" wire:sort:ignore>
                            <flux:button size="xs" icon="pencil-square" variant="subtle" wire:click="edit({{ $exp->id }})" />
                            <flux:modal.trigger name="delete-experience-{{ $exp->id }}">
                                <flux:button size="xs" icon="trash" variant="subtle" />
                            </flux:modal.trigger>
                        </div>
                    </flux:card>

                    <x-confirm-delete name="delete-experience-{{ $exp->id }}" title="Delete Experience?"
                        :message="'Are you sure you want to delete '.$exp->job_title.' at '.$exp->company_name.'?'"
                        action="delete({{ $exp->id }})" />
                </div>
            @empty
                <flux:text class="text-xs italic">No existing experience</flux:text>
            @endforelse
        </div>
    </div>
</flux:card>
