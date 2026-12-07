<?php

use App\Livewire\Forms\PersonalInfoForm;
use App\Models\PersonalInfo;
use Livewire\Component;

new class extends Component
{
    public PersonalInfoForm $form;

    public function mount(): void
    {
        $this->form->setPersonalInfo(PersonalInfo::current());
    }

    public function updated(string $property, mixed $value): void
    {
        $this->form->update($property, $value);
    }
};
?>

<flux:card class="space-y-4">
    <flux:heading class="text-xl font-extrabold!">Personal Info</flux:heading>

    <div class="flex flex-col gap-4 pl-1">
        <livewire:inputs.display-picture />

        <div class="flex flex-col sm:flex-row gap-4 w-full">
            <div class="flex-1">
                <flux:input wire:model.live.debounce.750ms="form.name" placeholder="Name" type="text" label="Name" />
            </div>
            <div class="flex-1">
                <flux:input wire:model.live.debounce.750ms="form.email" placeholder="you@example.com" type="email" label="Email" />
            </div>
        </div>
        <div class="flex flex-col sm:flex-row gap-4 w-full">
            <div class="flex-1">
                <flux:input wire:model.live.debounce.750ms="form.location" placeholder="Location" type="text" label="Location" />
            </div>
            <div class="flex-1">
                <flux:input wire:model.live.debounce.750ms="form.job_title" placeholder="Job Title" type="text" label="Job Title" />
            </div>
        </div>
        <flux:textarea wire:model.live.debounce.750ms="form.about" label="About" placeholder="About you..." />
    </div>
</flux:card>
