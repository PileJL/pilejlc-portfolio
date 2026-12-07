<?php

use App\Models\TechStack;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component
{
    #[Computed]
    public function stacks()
    {
        return TechStack::ordered()->get()->groupBy('category');
    }
};
?>

<div class="space-y-4">
    {{-- header --}}
    <div class="flex gap-4 items-center">
        {{-- back button --}}
        <a wire:navigate href="{{ route('main') }}" class="flex w-fit rounded-md border border-accent/5 px-3 py-1 hover:bg-accent hover:text-accent-foreground shadow-xs">
            <flux:icon.arrow-long-left class="size-7"/>
        </a>
        {{-- header text --}}
        <flux:heading class="font-black! text-xl!" level="2">Tech Stack</flux:heading>
    </div>

    @foreach (\App\Models\TechStack::CATEGORIES as $key => $label)
        @if ($this->stacks->has($key))
            <flux:card>
                <x-stack-category-list :stackName="$label" :stack="$this->stacks->get($key)->pluck('name')"/>
            </flux:card>
        @endif
    @endforeach
</div>
