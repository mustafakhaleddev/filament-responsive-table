<?php

namespace Wezlo\FilamentResponsiveTable;

use Filament\Support\Assets\Css;
use Filament\Support\Facades\FilamentAsset;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FilamentResponsiveTableServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-responsive-table';

    public function configurePackage(Package $package): void
    {
        $package->name(static::$name)
            ->hasConfigFile()
            ->hasViews();
    }

    public function packageBooted(): void
    {
        FilamentAsset::register([
            Css::make('filament-responsive-table', __DIR__ . '/../resources/dist/filament-responsive-table.css'),
        ], package: 'wezlo/filament-responsive-table');
    }
}
