<?php

use App\Livewire\Concerns\EditsSortableRecords;
use App\Models\SocialLink;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component
{
    use EditsSortableRecords;

    public ?string $name = null;
    public ?string $icon = null;
    public ?string $url = null;

    protected function recordClass(): string
    {
        return SocialLink::class;
    }

    protected function fields(): array
    {
        return ['name', 'icon', 'url'];
    }

    protected function label(): string
    {
        return 'Social link';
    }

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'icon' => ['nullable', Rule::in(array_keys(SocialLink::ICONS))],
            'url' => 'required|url|max:2048',
        ];
    }

    #[Computed]
    public function socialLinks()
    {
        return SocialLink::ordered()->get();
    }
};
?>

<flux:card class="space-y-4">
    <flux:heading class="text-xl font-extrabold!">Social Links</flux:heading>

    <form class="flex flex-col sm:flex-row gap-4 w-full pl-1 sm:items-start" wire:submit="save">
        <div class="flex-1">
            <flux:input wire:model="name" placeholder="LinkedIn" type="text" label="Name" />
        </div>
        <div class="flex-1">
            <flux:select wire:model="icon" label="Icon">
                <flux:select.option value="">None (generic link icon)</flux:select.option>
                @foreach (\App\Models\SocialLink::ICONS as $key => $label)
                    <flux:select.option value="{{ $key }}">{{ $label }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>
        <div class="flex-1">
            <flux:input wire:model="url" placeholder="https://..." type="url" label="URL" />
        </div>
        <div class="flex gap-2 sm:self-end sm:mb-0.5">
            @if ($editingId)
                <flux:button wire:click="cancelEdit" variant="ghost">Cancel</flux:button>
            @endif
            <flux:button class="w-full sm:w-30" variant="primary" type="submit">{{ $editingId ? 'Update' : 'Add' }}</flux:button>
        </div>
    </form>

    <div class="space-y-2">
        <flux:heading class="text-lg font-semibold!">Existing Social Links</flux:heading>
        <flux:text class="text-xs">Drag to reorder.</flux:text>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2" wire:sort="sort">
            @forelse ($this->socialLinks as $social)
                <div wire:key="social-{{ $social->id }}" wire:sort:item="{{ $social->id }}">
                    <flux:card size="sm" @class([
                        'flex items-center gap-2 text-sm py-2 px-3 cursor-grab',
                        'ring-2 ring-accent' => $editingId === $social->id,
                    ])>
                        <flux:icon.bars-2 class="size-4 shrink-0 text-zinc-400" />
                        <x-social-icon :icon="$social->icon" />
                        <div class="flex-1 min-w-0">
                            <flux:heading level="3" class="text-sm! font-semibold! truncate">{{ $social->name }}</flux:heading>
                            <flux:text class="text-xs truncate">{{ $social->url }}</flux:text>
                        </div>
                        <div class="flex items-center" wire:sort:ignore>
                            <flux:button size="xs" icon="pencil-square" variant="subtle" wire:click="edit({{ $social->id }})" />
                            <flux:modal.trigger name="delete-social-{{ $social->id }}">
                                <flux:button size="xs" icon="trash" variant="subtle" />
                            </flux:modal.trigger>
                        </div>
                    </flux:card>

                    <x-confirm-delete name="delete-social-{{ $social->id }}" title="Delete Social Link?"
                        :message="'Are you sure you want to delete '.$social->name.'?'"
                        action="delete({{ $social->id }})" />
                </div>
            @empty
                <flux:text class="text-xs italic">No existing social links</flux:text>
            @endforelse
        </div>
    </div>
</flux:card>
