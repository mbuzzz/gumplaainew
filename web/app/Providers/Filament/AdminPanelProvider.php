<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(\App\Filament\Auth\Login::class)
            ->colors([
                'primary' => Color::hex('#1d4ed8'),   // Armor Blue — RX-78 Blue
                'danger'  => Color::hex('#dc2626'),   // Thruster Red
                'gray'    => Color::hex('#1e293b'),   // Gunmetal Frame
                'info'    => Color::hex('#2563eb'),   // Secondary Blue
                'success' => Color::hex('#10b981'),   // Sensor Green
                'warning' => Color::hex('#fbbf24'),   // V-Fin Yellow
            ])
            ->font('Plus Jakarta Sans', provider: \Filament\FontProviders\GoogleFontProvider::class)
            ->viteTheme('resources/css/filament/admin.css')
            ->brandName('⬡ GUMPLA')
            ->brandLogo(null)
            ->favicon(asset('favicon.ico'))
            ->sidebarCollapsibleOnDesktop()
            ->breadcrumbs()
            ->navigationGroups([
                NavigationGroup::make()
                    ->label('Dashboard'),
                NavigationGroup::make()
                    ->label('Manajemen Sistem'),
                NavigationGroup::make()
                    ->label('Pengaturan Sekolah'),
                NavigationGroup::make()
                    ->label('Master Data'),
                NavigationGroup::make()
                    ->label('Kesiswaan'),
                NavigationGroup::make()
                    ->label('Kurikulum'),
                NavigationGroup::make()
                    ->label('Penilaian'),
                NavigationGroup::make()
                    ->label('Raport'),
                NavigationGroup::make()
                    ->label('Perangkat Ajar'),
                NavigationGroup::make()
                    ->label('Jadwal'),
                NavigationGroup::make()
                    ->label('Log & Audit'),
            ])
            ->sidebarCollapsibleOnDesktop()
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
