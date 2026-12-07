@props(['project'])

<flux:card size="sm" class="text-sm py-3 hover:bg-accent/5">
    <a @if ($project->link) href="{{ $project->link }}" target="_blank" @endif>
        {{-- project name --}}
        <flux:heading class="font-semibold! text-sm!" level="3">{{ $project->name }}</flux:heading>
        {{-- short desc --}}
        @if ($project->description)
            <flux:text class="text-xs mt-0.5">{{ $project->description }}</flux:text>
        @endif
    </a>
</flux:card>
