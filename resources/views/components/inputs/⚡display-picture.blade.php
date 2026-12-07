<?php

use App\Models\PersonalInfo;
use App\Support\Media;
use Flux\Flux;
use Livewire\Component;
use Livewire\WithFileUploads;

new class extends Component
{
    use WithFileUploads;

    public $photo;

    public ?string $url = null;

    public function mount(): void
    {
        $this->url = PersonalInfo::current()->display_pic_url;
    }

    public function updatedPhoto(): void
    {
        $this->validate(['photo' => 'image|max:10240']);

        $info = PersonalInfo::current();
        $oldPath = $info->display_pic_path;

        $info->update(['display_pic_path' => Media::store($this->photo, 'display-pictures')]);
        Media::delete($oldPath);

        $this->url = $info->display_pic_url;
        $this->reset('photo');

        Flux::toast('Display picture updated.', variant: 'success', duration: 2000);
    }
};
?>

<flux:field>
    <flux:label>Display Picture</flux:label>

    @if ($url)
        <img src="{{ $url }}" alt="Display picture" class="size-36 shrink-0 object-cover rounded shadow-sm border border-accent-content/30">
    @else
        <flux:card class="size-36 text-center shadow-sm items-center flex justify-center">
            <flux:text class="text-xs text-accent-content/40">Display Picture</flux:text>
        </flux:card>
    @endif

    {{-- Track the upload with Livewire's upload events so a failed upload stops the spinner and says why. --}}
    <div x-data="{ uploading: false, failed: false }"
        x-on:livewire-upload-start="uploading = true; failed = false"
        x-on:livewire-upload-finish="uploading = false"
        x-on:livewire-upload-cancel="uploading = false"
        x-on:livewire-upload-error="uploading = false; failed = true">
        <flux:input class="mt-3" type="file" wire:model.live="photo" accept="image/*" />
        <flux:error name="photo" />

        <flux:text x-show="failed" style="display: none" class="text-sm text-red-500 mt-2">
            Upload failed. The file may be larger than the server allows (max 10 MB).
        </flux:text>

        <div x-show="uploading" style="display: none" class="flex items-end space-x-1 mt-2">
            <x-loading class="inline" />
            <flux:text class="text-sm inline">Uploading...</flux:text>
        </div>
    </div>
</flux:field>
