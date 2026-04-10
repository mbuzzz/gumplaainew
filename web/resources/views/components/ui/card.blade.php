{{-- Forwards to <x-cards.card> -- kept for backward compatibility --}}
<x-cards.card {{ $attributes->except([]) }}>
    @if(isset($header)) <x-slot name="header">{{ $header }}</x-slot> @endif
    {{ $slot }}
    @if(isset($footer)) <x-slot name="footer">{{ $footer }}</x-slot> @endif
</x-cards.card>
