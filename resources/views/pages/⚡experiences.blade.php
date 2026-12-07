<?php

use App\Models\Experience;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component
{
    #[Computed]
    public function experiences()
    {
        return Experience::ordered()->get();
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
        <flux:heading class="font-black! text-xl!" level="2">Experiences</flux:heading>
    </div>

    {{-- experience list --}}
    <div class="space-y-3">
        @forelse ($this->experiences as $experience)
            <flux:card wire:key="experience-{{ $experience->id }}" class="space-y-2">
                <x-experience-item class="p-0! m-0!" :title="$experience->job_title" :employmentType="$experience->employment_type"
                    :company="$experience->company_name" :companyLink="$experience->company_website" :date="$experience->time_rendered"/>
                @if ($experience->description)
                    <div class="pt-3">
                        <flux:text class="text-sm whitespace-pre-line">{{ $experience->description }}</flux:text>
                    </div>
                @endif
            </flux:card>
        @empty
            <flux:text>No experience yet.</flux:text>
        @endforelse
    </div>
</div>
