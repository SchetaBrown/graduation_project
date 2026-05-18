<?php

namespace App\Providers;

use App\Services\Interfaces\PdfDocumentServiceInterface;
use App\Services\PdfDocumentService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    protected const SINGLON = [
        PdfDocumentServiceInterface::class => PdfDocumentService::class
    ];

    public function register(): void
    {
        foreach (self::SINGLON as $abstract => $concrete) {
            $this->app->singleton($abstract, $concrete);
        }
    }

    public function boot(): void
    {

    }
}
