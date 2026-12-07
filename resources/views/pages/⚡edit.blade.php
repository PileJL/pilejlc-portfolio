<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div class="space-y-4">
    <div class="flex justify-between items-center">
        <a wire:navigate href="{{ route('main') }}" class="flex items-center gap-2 w-fit rounded-md border border-accent/5 px-3 py-1 hover:bg-accent hover:text-accent-foreground shadow-xs">
            <flux:icon.arrow-long-left class="size-7" />
            <span class="text-sm font-semibold">View site</span>
        </a>
        <flux:button size="sm" variant="ghost" href="{{ route('logout') }}" icon="arrow-right-start-on-rectangle">Log out</flux:button>
    </div>

    <livewire:edit.personal-info />
    <livewire:edit.experiences />
    <livewire:edit.certificates />
    <livewire:edit.tech-stack />
    <livewire:edit.projects />
    <livewire:edit.social-links />
</div>
