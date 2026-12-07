<?php

namespace App\Livewire\Forms;

use App\Models\PersonalInfo;
use Exception;
use Flux\Flux;
use Livewire\Attributes\Validate;
use Livewire\Form;

class PersonalInfoForm extends Form
{
    /** Fields that autosave when changed. */
    public const FIELDS = ['name', 'email', 'location', 'job_title', 'about'];

    public ?PersonalInfo $personalInfo = null;

    #[Validate('required|string|max:255')]
    public ?string $name = null;

    #[Validate('nullable|email|max:255')]
    public ?string $email = null;

    #[Validate('nullable|string|max:255')]
    public ?string $location = null;

    #[Validate('nullable|string|max:255')]
    public ?string $job_title = null;

    #[Validate('nullable|string')]
    public ?string $about = null;

    public function setPersonalInfo(PersonalInfo $personalInfo): void
    {
        $this->personalInfo = $personalInfo;
        $this->fill($personalInfo->only(self::FIELDS));
    }

    /**
     * Validate and save a single changed field. $property is the full Livewire
     * property name, e.g. "personalInfoForm.name".
     */
    public function update(string $property, mixed $value): void
    {
        $field = str_replace($this->getPropertyName().'.', '', $property);

        if (! in_array($field, self::FIELDS, true)) {
            return;
        }

        $this->validateOnly($field);

        try {
            $this->personalInfo->update([$field => $value === '' ? null : $value]);
            Flux::toast('Your changes have been saved.', variant: 'success', duration: 1000);
        } catch (Exception $e) {
            Flux::toast(heading: 'Failed to save changes.', text: $e->getMessage(), variant: 'danger', duration: 4000);
        }
    }
}
