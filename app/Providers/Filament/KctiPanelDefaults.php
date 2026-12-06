<?php

namespace App\Providers\Filament;

use App\Http\Middleware\ResetCurrentInstitute;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\View\View;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

/**
 * Branding and middleware shared by the admin, institute, and student panels.
 */
class KctiPanelDefaults
{
    public static function apply(Panel $panel): Panel
    {
        return $panel
            ->brandName('KCTI')
            ->brandLogo(fn (): HtmlString => new HtmlString('<a href="'.e(route('site.home')).'" aria-label="KCTI home" style="display:inline-flex;height:100%"><img src="'.e(asset('images/site/krnati_light.png')).'" alt="KCTI" style="height:100%;width:auto"></a>'))
            ->darkModeBrandLogo(fn (): HtmlString => new HtmlString('<a href="'.e(route('site.home')).'" aria-label="KCTI home" style="display:inline-flex;height:100%"><img src="'.e(asset('images/site/krnati_dark.png')).'" alt="KCTI" style="height:100%;width:auto"></a>'))
            ->brandLogoHeight('2.75rem')
            ->font('Plus Jakarta Sans')
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->sidebarWidth('15rem')
            ->colors([
                'primary' => Color::hex('#c75d16'),
                'gray' => Color::Slate,
            ])
            ->darkMode(true)
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): View => view('filament.auth.login-background'),
            )
            ->middleware([
                ResetCurrentInstitute::class,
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
