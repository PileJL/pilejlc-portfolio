@props(['certificates'])

<div class="space-y-1.5 rounded-md border border-accent/5 px-5 py-3">
    {{-- header --}}
    <div class="flex justify-between items-center">
        <flux:heading class="font-black! text-lg!" level="2">Certificates</flux:heading>
        <div class="flex gap-1 items-center">
            <flux:link wire:navigate href="{{ route('certificates') }}" variant="subtle" class="text-[11px]">View All </flux:link>
            <flux:icon.chevron-right class="size-3 text-accent-content"/>
        </div>
    </div>
    {{-- content --}}
    <div class="space-y-3">
        @forelse ($certificates as $certificate)
            <x-certificate-card :certificate="$certificate" wire:key="certificate-{{ $certificate->id }}" />
        @empty
            <flux:text>-</flux:text>
        @endforelse
    </div>
</div>
