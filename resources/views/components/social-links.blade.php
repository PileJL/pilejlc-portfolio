@props(['socialLinks'])

<div class="space-y-1.5 rounded-md border border-accent/5 px-5 py-3">
    {{-- header --}}
    <flux:heading class="font-black! text-lg!" level="2">Social Links</flux:heading>
    {{-- content --}}
    <div class="grid grid-cols-2 gap-2 sm:flex sm:justify-between sm:items-center px-1">
        @forelse ($socialLinks as $social)
            <a href="{{ $social->url }}" target="_blank" class="flex gap-1 items-center">
                <x-social-icon :icon="$social->icon" />
                <flux:text class="text-accent-content font-semibold">{{ $social->name }}</flux:text>
            </a>
        @empty
            <flux:text>-</flux:text>
        @endforelse
    </div>
</div>
