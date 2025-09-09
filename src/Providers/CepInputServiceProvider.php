<?php

use Spatie\LaravelPackageTools\PackageServiceProvider;

class CepInputServiceProvider extends PackageServiceProvider
{

    public function configurePackage(\Spatie\LaravelPackageTools\Package $package): void
    {
        $package
            ->name('filament-cep-input');
    }
}
