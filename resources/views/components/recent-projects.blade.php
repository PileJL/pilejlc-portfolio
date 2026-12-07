@props(['projects'])

<div class="space-y-1.5 rounded-md border border-accent/5 px-5 py-3">
    {{-- header --}}
    <div class="flex justify-between items-center">
        <flux:heading class="font-black! text-lg!" level="2">Recent Projects</flux:heading>
        <div class="flex gap-1 items-center">
            <flux:link wire:navigate href="{{ route('projects') }}" variant="subtle" class="text-[11px]">View All </flux:link>
            <flux:icon.chevron-right class="size-3 text-accent-content"/>
        </div>
    </div>
    {{-- content --}}
    <div class="flex flex-col gap-3">
        @forelse ($projects as $project)
            <x-project-card :project="$project" wire:key="project-{{ $project->id }}" />
        @empty
            <flux:text>-</flux:text>
        @endforelse
    </div>
</div>
