@props(['personalInfo'])

{{-- on phones the picture stretches to match the text column (top of name to bottom of button); fixed size from sm up --}}
<div class="flex gap-4">
    {{-- left side -> image --}}
    @if($personalInfo?->display_pic_url)
        <flux:avatar class="w-28 h-auto self-stretch sm:size-36 shrink-0" src="{{ $personalInfo->display_pic_url }}" />
    @else
        <flux:card class="w-28 h-auto self-stretch sm:size-36 shrink-0 text-center shadow-sm items-center flex justify-center">
            <flux:text class="text-xs text-accent-content/40">Display Picture</flux:text>
        </flux:card>
    @endif

    {{-- right side --}}
    {{-- min-w-0 lets this column shrink to the screen instead of overflowing it --}}
    <div class="flex flex-col flex-1 min-w-0 gap-3 sm:pt-2 justify-between">
        {{-- header texts --}}
        <div class="flex flex-col">
            {{-- name and theme selection--}}
            <div class="flex gap-1 items-center sm:justify-between">
                {{-- name --}}
                <flux:heading class="font-black! text-xl! sm:text-2xl! leading-tight!" level="1">{{ $personalInfo->name ?? '-' }}</flux:heading>
                {{-- theme selection --}}
                <x-theme-selection-dropdown/>
                <x-theme-selection-radio-group/>
            </div>
            {{-- location --}}
            <div class="flex items-center gap-1">
                <flux:text class="text-xs">{{ $personalInfo->location ?? '-' }}</flux:text>
                <flux:icon.map-pin class="size-4 shrink-0 [:where(&)]:text-zinc-500 [:where(&)]:dark:text-white/70"/>
            </div>
            {{-- title --}}
            <flux:heading level="2" class="text-sm! font-bold">{{ $personalInfo->job_title ?? '-' }}</flux:heading>
        </div>
        {{-- send email button --}}
        @if ($personalInfo?->email)
            <flux:button href="mailto:{{ $personalInfo->email }}" variant="primary" class="w-full sm:w-46">Send Email</flux:button>
        @endif
    </div>
</div>