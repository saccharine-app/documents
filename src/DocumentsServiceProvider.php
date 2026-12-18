<?php

namespace Saccharine\Documents;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Config;
use Saccharine\Documents\Interfaces\HtmlToPdfInterface;
use Saccharine\Documents\Interfaces\FillablePdfInterface;
use Saccharine\Documents\Services\GotenbergService;
use Saccharine\Documents\Services\PdftkService;
use Saccharine\Documents\Drivers\FillablePdfDriver;
use Saccharine\Templates\Support\TemplateDriverRegistry;

class DocumentsServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Merge the package configuration
        $this->mergeConfigFrom(__DIR__.'/../config/documents.php', 'documents');

        // Bind the HTML to PDF Engine based on configuration
        $this->app->bind(HtmlToPdfInterface::class, function ($app) {
            $engine = config('documents.html_engine');

            return match ($engine) {
                'gotenberg' => new GotenbergService(),
                // 'dompdf' => new DomPdfService(), // Easy to add later!
                default => throw new \Exception("Unsupported HTML to PDF engine: {$engine}"),
            };
        });

        // Bind the Fillable PDF Engine based on configuration
        $this->app->bind(FillablePdfInterface::class, function ($app) {
            $engine = config('documents.fillable_pdf_engine');

            return match ($engine) {
                'pdftk' => new PdftkService(),
                default => throw new \Exception("Unsupported Fillable PDF engine: {$engine}"),
            };
        });
    }

    /**
     * Bootstrap any package services.
     */
    public function boot(): void
    {
        // Load the migrations
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        // Allow the host application to publish the config file
        $this->publishes([
            __DIR__.'/../config/documents.php' => config_path('documents.php'),
        ], 'documents-config');

        // Register package views (e.g., resources/views mapped to 'saccharine-documents')
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'saccharine-documents');

        if ($this->app->bound(TemplateDriverRegistry::class)) {
            $this->app->make(TemplateDriverRegistry::class)
                ->register('fillable_pdf', FillablePdfDriver::class);
        }
    }
}