<?php

namespace App\Providers;

use Filament\Panel; // Importe o Panel
use Filament\PanelProvider; // Importe o PanelProvider (mesmo que a classe seja ServiceProvider)
use Filament\Support\Colors\Color;
use Filament\Pages; // Importe as páginas padrão
use Filament\Widgets; // Importe os widgets padrão

// Importe seus widgets personalizados aqui
use App\Filament\Widgets\MyNoFillChart;
use App\Filament\Widgets\PayloadsOverview;
use App\Filament\Widgets\FormPayloadsOverview;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Provavelmente você encontrará a configuração do seu painel Filament aqui:
        Panel::make()
            ->default()
            ->id('admin') // Ou qualquer ID que seu painel use
            ->path('/admin') // Ou qualquer caminho que seu painel use
            ->login()
            ->colors([
                'primary' => Color::Amber,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class, // A página Dashboard é a sua "home"
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                // Widgets padrão do Filament
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,

                // --- ADICIONE SEUS WIDGETS PERSONALIZADOS AQUI! ---
                MyNoFillChart::class,
                PayloadsOverview::class,
                FormPayloadsOverview::class,
            ])
            // ... (outras configurações do painel, como middleware, authMiddleware)
            ;
    }
}