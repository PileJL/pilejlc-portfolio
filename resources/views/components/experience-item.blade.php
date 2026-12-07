@props([
    'title' => null,
    'company' => null,
    'companyLink' => null,
    'date' => null,
    'employmentType' => null
])

<div {{ $attributes->merge(['class' => 'flex justify-between p-2 -mx-2 rounded-lg transition duration-150 ease-in-out']) }} >
    {{-- title and company --}}
    <div>
        {{-- title --}}
        <flux:heading level="3" class="text-sm! font-semibold! text-nowrap">{{ $title }}</flux:heading>

        <div class="flex gap-1 items-center">
            {{-- company (linked only when a website is set) --}}
            <flux:text class="text-xs">
                @if ($companyLink)
                    <flux:link href="{{ $companyLink }}" target="_blank" variant="subtle">{{ $company }}</flux:link>
                @else
                    {{ $company }}
                @endif
            </flux:text>
            {{-- employment type --}}
            @if ($employmentType)
                <flux:text class="text-[10.5px]">· {{ $employmentType }}</flux:text>
            @endif
        </div>
    </div>
    {{-- date --}}
    <flux:text class="text-[11px] text-nowrap">{{ $date }}</flux:text>
</div>
