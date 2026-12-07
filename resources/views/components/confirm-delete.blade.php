@props([
    'name',
    'title' => 'Delete?',
    'message' => 'Are you sure?',
    'action',
])

{{-- Delete confirmation modal. Open it with <flux:modal.trigger name="..."> --}}
<flux:modal name="{{ $name }}">
    <div class="space-y-3">
        <div class="space-y-1">
            <flux:heading size="lg">{{ $title }}</flux:heading>
            <flux:text class="text-xs">{{ $message }}</flux:text>
        </div>
        <div class="flex gap-2 justify-end">
            <flux:modal.close>
                <flux:button size="sm" variant="ghost">Cancel</flux:button>
            </flux:modal.close>
            <flux:button size="sm" variant="danger" wire:click="{{ $action }}" x-on:click="$flux.modal('{{ $name }}').close()">Delete</flux:button>
        </div>
    </div>
</flux:modal>
