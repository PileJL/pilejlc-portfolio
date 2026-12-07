<?php

use App\Models\Certificate;
use App\Models\Experience;
use App\Models\PersonalInfo;
use App\Models\Project;
use App\Models\SocialLink;
use App\Models\TechStack;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component
{
    #[Computed]
    public function personalInfo()
    {
        return PersonalInfo::current();
    }

    #[Computed]
    public function mainStack()
    {
        return TechStack::where('category', 'main')->ordered()->get();
    }

    /** Only the first two are shown here; the rest are on the projects page ("View All"). */
    #[Computed]
    public function projects()
    {
        return Project::ordered()->take(2)->get();
    }

    #[Computed]
    public function socialLinks()
    {
        return SocialLink::ordered()->get();
    }

    #[Computed]
    public function experiences()
    {
        return Experience::ordered()->get();
    }

    /** Only the first two are shown here; the rest are on the certificates page ("View All"). */
    #[Computed]
    public function certificates()
    {
        return Certificate::ordered()->take(2)->get();
    }
};
?>

<div class="w-full">
    {{-- header --}}
    <x-header :personalInfo="$this->personalInfo"/>

    {{-- Separator --}}
    <flux:separator variant="subtle" class="mt-7" />

    {{-- body --}}
    <div class="flex flex-col md:flex-row gap-2 mt-6">
        {{-- left side --}}
        <div class="flex flex-col gap-2 w-full md:w-3/5">
            <x-about :about="$this->personalInfo->about"/>
            <x-tech-stack :stack="$this->mainStack"/>
            <x-recent-projects :projects="$this->projects"/>
        </div>
        {{-- right side --}}
        <div class="flex flex-col gap-2 w-full md:w-2/5">
            <x-experience :experiences="$this->experiences"/>
            <x-certificates :certificates="$this->certificates"/>
        </div>
    </div>

    {{-- full-width row below both columns --}}
    <div class="mt-2">
        <x-social-links :socialLinks="$this->socialLinks"/>
    </div>
</div>
