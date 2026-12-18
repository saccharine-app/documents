<?php

namespace Saccharine\Documents\Drivers;

use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Saccharine\Documents\Interfaces\FillablePdfInterface;
use Saccharine\Templates\Contracts\TemplateDriverInterface;
use Saccharine\Templates\Models\TemplateVersion;
use Saccharine\Templates\Support\TemplateContext;

class FillablePdfDriver implements TemplateDriverInterface
{
    public function __construct(
        protected FillablePdfInterface $fillablePdf,
    ) {}

    public function key(): string
    {
        return 'fillable_pdf';
    }

    public function label(): string
    {
        return 'Fillable PDF';
    }

    public function isTextBased(): bool
    {
        return false;
    }

    public function render(TemplateVersion $version, TemplateContext $context): string
    {
        if (! $version->asset_path) {
            throw new RuntimeException(
                "Template version [{$version->id}] does not have an asset_path configured."
            );
        }

        $disk = $version->meta['disk'] ?? config('filesystems.default');
        $fullPath = Storage::disk($disk)->path($version->asset_path);

        return $this->renderRaw($fullPath, $context);
    }

    public function renderRaw(string $source, TemplateContext $context): string
    {
        return $this->fillablePdf->fill($source, $context->toFlatArray());
    }
}