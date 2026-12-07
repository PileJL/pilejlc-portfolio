@props(['certificate'])

{{-- Certificate card; opens the certificate image in a modal when it has one. --}}
<div>
    @if ($certificate->image_url)
        <flux:modal.trigger name="view-cert-{{ $certificate->id }}">
            <flux:card size="sm" class="text-sm py-2 px-3 hover:bg-accent/5 cursor-pointer">
                <flux:heading level="3" class="text-sm! font-semibold!">{{ $certificate->name }}</flux:heading>
                <flux:text class="text-xs">{{ $certificate->platform }}</flux:text>
            </flux:card>
        </flux:modal.trigger>

        <flux:modal variant="bare" name="view-cert-{{ $certificate->id }}" class="w-full sm:p-4 sm:max-w-4xl" :closable="false">
            <img src="{{ $certificate->image_url }}" alt="{{ $certificate->name }}" class="w-full h-auto rounded-sm" loading="lazy">
        </flux:modal>
    @else
        <flux:card size="sm" class="text-sm py-2 px-3">
            <flux:heading level="3" class="text-sm! font-semibold!">{{ $certificate->name }}</flux:heading>
            <flux:text class="text-xs">{{ $certificate->platform }}</flux:text>
        </flux:card>
    @endif
</div>
