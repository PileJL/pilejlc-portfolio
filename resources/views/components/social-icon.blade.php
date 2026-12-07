@props(['icon' => null, 'size' => 'size-4'])

{{-- Renders a brand icon from components/icons/{icon}, or a generic link icon. --}}
@if ($icon && array_key_exists($icon, \App\Models\SocialLink::ICONS))
    <x-dynamic-component :component="'icons.'.$icon" :size="$size" />
@else
    <flux:icon.link class="{{ $size }}" />
@endif
