{{-- Forwards to <x-badges.badge> -- kept for backward compatibility --}}
<x-badges.badge {{ $attributes->except([]) }}>{{ $slot }}</x-badges.badge>
