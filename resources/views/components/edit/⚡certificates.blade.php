<?php

use App\Livewire\Concerns\EditsSortableRecords;
use App\Models\Certificate;
use App\Support\Media;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

new class extends Component
{
    use EditsSortableRecords {
        cancelEdit as resetForm;
    }
    use WithFileUploads;

    public ?string $name = null;
    public ?string $platform = null;
    public $image;

    /** Bumped to clear the file input after saving. */
    public int $uploadKey = 0;

    protected function recordClass(): string
    {
        return Certificate::class;
    }

    protected function fields(): array
    {
        return ['name', 'platform'];
    }

    protected function label(): string
    {
        return 'Certificate';
    }

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'platform' => 'required|string|max:255',
            // Optional; when editing, leaving it empty keeps the current image.
            'image' => 'nullable|image|max:10240',
        ];
    }

    #[Computed]
    public function certificates()
    {
        return Certificate::ordered()->get();
    }

    protected function persist(array $data): void
    {
        unset($data['image']);

        if ($this->image) {
            $data['image_path'] = Media::store($this->image, 'certificates');
        }

        if (! $this->editingId) {
            Certificate::create($data);

            return;
        }

        $certificate = Certificate::findOrFail($this->editingId);
        $oldPath = $certificate->image_path;
        $certificate->update($data);

        if (isset($data['image_path'])) {
            Media::delete($oldPath);
        }
    }

    public function cancelEdit(): void
    {
        $this->resetForm();
        $this->reset('image');
        $this->uploadKey++;
    }
};
?>

<flux:card class="space-y-4">
    <flux:heading class="text-xl font-extrabold!">Certificates</flux:heading>

    <form class="flex flex-col sm:flex-row gap-4 w-full pl-1 sm:items-start" wire:submit="save">
        <div class="flex-1">
            <flux:input wire:model="name" placeholder="Name" type="text" label="Name" />
        </div>
        <div class="flex-1">
            <flux:input wire:model="platform" placeholder="Platform or Company" type="text" label="Platform" />
        </div>
        <div class="flex-1 truncate">
            <flux:input wire:key="cert-image-{{ $uploadKey }}" wire:model="image" type="file" accept="image/*"
                :label="$editingId ? 'Replace Image (optional)' : 'Image (optional)'" />
        </div>
        <div class="flex gap-2 sm:self-end sm:mb-0.5">
            @if ($editingId)
                <flux:button wire:click="cancelEdit" variant="ghost">Cancel</flux:button>
            @endif
            <flux:button class="w-full sm:w-30" variant="primary" type="submit" wire:loading.attr="disabled" wire:target="image,save">
                {{ $editingId ? 'Update' : 'Add' }}
            </flux:button>
        </div>
    </form>

    <div class="space-y-2">
        <flux:heading class="text-lg font-semibold!">Existing Certificates</flux:heading>
        <flux:text class="text-xs">Drag to reorder.</flux:text>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2" wire:sort="sort">
            @forelse ($this->certificates as $cert)
                <div wire:key="certificate-{{ $cert->id }}" wire:sort:item="{{ $cert->id }}">
                    <flux:card size="sm" @class([
                        'flex items-center gap-2 text-sm py-2 px-3 hover:bg-accent/5 w-full cursor-grab',
                        'ring-2 ring-accent' => $editingId === $cert->id,
                    ])>
                        <flux:icon.bars-2 class="size-4 shrink-0 text-zinc-400" />
                        <div class="flex-1 min-w-0 select-none">
                            <flux:heading level="3" class="text-sm! font-semibold! truncate">{{ $cert->name }}</flux:heading>
                            <flux:text class="text-xs truncate">
                                {{ $cert->platform }}
                                @unless ($cert->image_url) · <span class="italic">no image</span> @endunless
                            </flux:text>
                        </div>
                        <div class="flex items-center" wire:sort:ignore>
                            @if ($cert->image_url)
                                <flux:modal.trigger name="view-cert-{{ $cert->id }}">
                                    <flux:button size="xs" icon="eye" variant="subtle" />
                                </flux:modal.trigger>
                            @endif
                            <flux:button size="xs" icon="pencil-square" variant="subtle" wire:click="edit({{ $cert->id }})" />
                            <flux:modal.trigger name="delete-cert-{{ $cert->id }}">
                                <flux:button size="xs" icon="trash" variant="subtle" />
                            </flux:modal.trigger>
                        </div>
                    </flux:card>

                    @if ($cert->image_url)
                        <flux:modal variant="bare" name="view-cert-{{ $cert->id }}" class="w-full sm:p-4 sm:max-w-4xl" :closable="false">
                            <img src="{{ $cert->image_url }}" alt="{{ $cert->name }}" class="w-full h-auto rounded-sm">
                        </flux:modal>
                    @endif

                    <x-confirm-delete name="delete-cert-{{ $cert->id }}" title="Delete Certificate?"
                        :message="'Are you sure you want to delete '.$cert->name.'?'"
                        action="delete({{ $cert->id }})" />
                </div>
            @empty
                <flux:text class="text-xs italic">No existing certificates</flux:text>
            @endforelse
        </div>
    </div>
</flux:card>
