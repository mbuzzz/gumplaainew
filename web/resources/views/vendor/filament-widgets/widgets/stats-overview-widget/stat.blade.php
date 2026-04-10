@php
    use Filament\Support\Enums\IconPosition;
    use Filament\Widgets\View\Components\StatsOverviewWidgetComponent\StatComponent\DescriptionComponent;
    use Illuminate\View\ComponentAttributeBag;

    $descriptionColor = $getDescriptionColor() ?? 'gray';
    $descriptionIcon = $getDescriptionIcon();
    $descriptionIconPosition = $getDescriptionIconPosition();
    $url = $getUrl();
    $tag = $url ? 'a' : 'div';
    $color = $getColor() ?? 'primary';

    $accentColors = [
        'primary' => ['bar' => '#1d4ed8', 'text' => '#1d4ed8', 'bg' => 'bg-blue-50', 'badge' => 'border-blue-700 text-blue-700 bg-blue-100'],
        'success'  => ['bar' => '#10b981', 'text' => '#10b981', 'bg' => 'bg-emerald-50', 'badge' => 'border-emerald-600 text-emerald-700 bg-emerald-100'],
        'danger'   => ['bar' => '#dc2626', 'text' => '#dc2626', 'bg' => 'bg-red-50', 'badge' => 'border-red-600 text-red-700 bg-red-100'],
        'warning'  => ['bar' => '#fbbf24', 'text' => '#92400e', 'bg' => 'bg-amber-50', 'badge' => 'border-amber-500 text-amber-800 bg-amber-100'],
        'info'     => ['bar' => '#2563eb', 'text' => '#2563eb', 'bg' => 'bg-blue-50', 'badge' => 'border-blue-600 text-blue-700 bg-blue-100'],
        'gray'     => ['bar' => '#475569', 'text' => '#475569', 'bg' => 'bg-slate-50', 'badge' => 'border-slate-500 text-slate-700 bg-slate-100'],
    ];
    $accent = $accentColors[$color] ?? $accentColors['primary'];
@endphp

<{{ $tag }}
    @if ($url)
        {{ \Filament\Support\generate_href_html($url, $shouldOpenUrlInNewTab()) }}
    @endif
    {{
        $getExtraAttributeBag()
            ->class([
                'fi-wi-stats-overview-stat',
                'group relative bg-white border-2 border-slate-900 overflow-hidden transition-all duration-100 ease-in',
                'hover:-translate-x-0.5 hover:-translate-y-0.5',
            ])
            ->style(['box-shadow: 4px 4px 0px 0px rgba(15,23,42,1)'])
    }}
>
    {{-- Accent color bar (left edge) --}}
    <div class="absolute inset-y-0 left-0 w-1" style="background-color: {{ $accent['bar'] }}"></div>

    {{-- Content --}}
    <div class="pl-4 pr-4 pt-4 pb-3">

        {{-- Label --}}
        <div class="flex items-center gap-2 mb-2">
            @if ($icon = $getIcon())
                {{ \Filament\Support\generate_icon_html($icon, attributes: (new \Illuminate\View\ComponentAttributeBag)->class(['w-3.5 h-3.5 shrink-0'])->style(['color: '.$accent['bar']])) }}
            @endif
            <span class="fi-wi-stats-overview-stat-label text-[0.6rem] font-mono font-bold uppercase tracking-[0.18em] text-slate-500 leading-none">
                {{ $getLabel() }}
            </span>
        </div>

        {{-- Value --}}
        <div class="fi-wi-stats-overview-stat-value font-mono text-3xl font-black text-slate-900 leading-none tracking-tight mb-2">
            {{ $getValue() }}
        </div>

        {{-- Description --}}
        @if ($description = $getDescription())
            <div class="flex items-center gap-1.5 mt-1.5">
                @if ($descriptionIcon && in_array($descriptionIconPosition, [IconPosition::Before, 'before']))
                    {{ \Filament\Support\generate_icon_html($descriptionIcon, attributes: (new \Illuminate\View\ComponentAttributeBag)->class(['w-3 h-3 shrink-0'])->style(['color: '.$accent['bar']])) }}
                @endif
                <span class="fi-wi-stats-overview-stat-description text-[0.625rem] font-mono uppercase tracking-widest" style="color: {{ $accent['text'] }}">
                    {{ $description }}
                </span>
                @if ($descriptionIcon && in_array($descriptionIconPosition, [IconPosition::After, 'after']))
                    {{ \Filament\Support\generate_icon_html($descriptionIcon, attributes: (new \Illuminate\View\ComponentAttributeBag)->class(['w-3 h-3 shrink-0'])->style(['color: '.$accent['bar']])) }}
                @endif
            </div>
        @endif
    </div>

    {{-- Bottom accent strip --}}
    <div class="h-0.5 w-full" style="background-color: {{ $accent['bar'] }}; opacity: 0.2;"></div>
</{{ $tag }}>
