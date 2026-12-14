@props([
    'title' => null,
    'company' => null,
    'companyLink' => null,
    'date' => null,
    'employmentType' => null
])

<div {{ $attributes->merge(['class' => 'flex flex-col sm:flex-row sm:justify-between gap-0.5 sm:gap-3 p-2 -mx-2 rounded-lg transition duration-150 ease-in-out']) }} >
    {{-- title and company (on phones the date drops below; min-w-0 lets long names wrap) --}}
    <div class="min-w-0">
        {{-- title --}}
        <flux:heading level="3" class="text-sm! font-semibold!">{{ $title }}</flux:heading>

        {{-- company (linked only when a website is set) and employment type, wrapping as one line of text --}}
        <flux:text class="text-xs">
            @if ($companyLink)
                <flux:link href="{{ $companyLink }}" target="_blank" variant="subtle">{{ $company }}</flux:link>
            @else
                {{ $company }}
            @endif
            @if ($employmentType)
                <span class="text-[10.5px] whitespace-nowrap">· {{ $employmentType }}</span>
            @endif
        </flux:text>
    </div>
    {{-- date --}}
    <flux:text class="text-[11px] text-nowrap shrink-0">{{ $date }}</flux:text>
</div>
