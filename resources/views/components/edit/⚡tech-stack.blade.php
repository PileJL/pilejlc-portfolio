<?php

use App\Livewire\Concerns\EditsSortableRecords;
use App\Models\TechStack;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component
{
    use EditsSortableRecords;

    public ?string $name = null;
    public ?string $category = 'main';

    protected function recordClass(): string
    {
        return TechStack::class;
    }

    protected function fields(): array
    {
        return ['name', 'category'];
    }

    protected function label(): string
    {
        return 'Tech';
    }

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'category' => ['required', Rule::in(array_keys(TechStack::CATEGORIES))],
        ];
    }

    #[Computed]
    public function stacks()
    {
        return TechStack::ordered()->get()->groupBy('category');
    }

    /**
     * Moving a tech to another category puts it at the end of that category.
     */
    protected function persist(array $data): void
    {
        if (! $this->editingId) {
            TechStack::create($data);

            return;
        }

        $tech = TechStack::findOrFail($this->editingId);
        $changedCategory = $tech->category !== $data['category'];
        $tech->update($data);

        if ($changedCategory) {
            $tech->moveTo(PHP_INT_MAX);
        }
    }

    public function cancelEdit(): void
    {
        $this->resetValidation();
        $this->reset('editingId', 'name');
    }
};
?>

<flux:card class="space-y-4">
    <flux:heading class="text-xl font-extrabold!">Tech Stack</flux:heading>

    <form class="flex flex-col sm:flex-row gap-4 w-full pl-1 sm:items-start" wire:submit="save">
        <div class="flex-1">
            <flux:input wire:model="name" placeholder="Laravel" type="text" label="Name" />
        </div>
        <div class="flex-1">
            <flux:select wire:model="category" label="Category">
                @foreach (\App\Models\TechStack::CATEGORIES as $key => $label)
                    <flux:select.option value="{{ $key }}">{{ $label }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>
        <div class="flex gap-2 sm:self-end sm:mb-0.5">
            @if ($editingId)
                <flux:button wire:click="cancelEdit" variant="ghost">Cancel</flux:button>
            @endif
            <flux:button class="w-full sm:w-30" variant="primary" type="submit">{{ $editingId ? 'Update' : 'Add' }}</flux:button>
        </div>
    </form>

    <flux:text class="text-xs pl-1">Drag to reorder within a category.</flux:text>

    @foreach (\App\Models\TechStack::CATEGORIES as $key => $label)
        <div class="space-y-2 pl-1">
            <flux:heading class="text-md font-semibold!">{{ $label }}</flux:heading>
            <div class="flex flex-wrap gap-2" wire:sort="sort">
                @forelse ($this->stacks->get($key, []) as $tech)
                    <div wire:key="tech-{{ $tech->id }}" wire:sort:item="{{ $tech->id }}">
                        <flux:card size="sm" @class([
                            'flex items-center gap-1 text-sm py-0.5 pl-3 pr-1 cursor-grab',
                            'ring-2 ring-accent' => $editingId === $tech->id,
                        ])>
                            <span class="select-none">{{ $tech->name }}</span>
                            <div class="flex items-center" wire:sort:ignore>
                                <flux:button size="xs" icon="pencil-square" variant="subtle" wire:click="edit({{ $tech->id }})" />
                                <flux:modal.trigger name="delete-tech-{{ $tech->id }}">
                                    <flux:button size="xs" icon="x-mark" variant="subtle" />
                                </flux:modal.trigger>
                            </div>
                        </flux:card>

                        <x-confirm-delete name="delete-tech-{{ $tech->id }}" title="Delete Tech?"
                            :message="'Are you sure you want to delete '.$tech->name.'?'"
                            action="delete({{ $tech->id }})" />
                    </div>
                @empty
                    <flux:text class="text-xs italic">Nothing here yet</flux:text>
                @endforelse
            </div>
        </div>
    @endforeach
</flux:card>
