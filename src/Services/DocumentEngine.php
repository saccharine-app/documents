<?php

namespace Saccharine\Documents\Services;

use Saccharine\Documents\Interfaces\FillablePdfInterface;
use Saccharine\Documents\Interfaces\HtmlToPdfInterface;
use Saccharine\Templates\Models\TemplateVersion;
use Saccharine\Templates\Support\TemplateContext;
use Saccharine\Templates\TemplateEngine;

class DocumentEngine
{
    public function __construct(
        protected TemplateEngine $templates,
        protected HtmlToPdfInterface $htmlEngine,
        protected FillablePdfInterface $fillableEngine,
    ) {}

    /**
     * Render a stored TemplateVersion into PDF bytes.
     *
     * @param  array<string, mixed>  $input
     */
    public function renderVersion(
        TemplateVersion $version,
        ?TemplateContext $context = null,
        array $input = [],
    ): string {
        $output = $this->templates->renderVersion($version, $context, $input);

        if ($version->driver === 'fillable_pdf') {
            return $output;
        }

        return $this->htmlEngine->convertHtml($output);
    }

    /**
     * Hydrate ad-hoc markup via TemplateEngine and convert it to a PDF.
     *
     * @param  TemplateContext|array<string, mixed>  $payload
     */
    public function generateFromMarkup(
        string $content,
        TemplateContext|array $payload,
        string $format = 'blade',
    ): string {
        // Keep backwards compatibility if a caller still passes 'html_blade'
        $driver = $format === 'html_blade' ? 'blade' : $format;

        $compiledHtml = $this->templates->renderRaw($content, $payload, $driver);

        return $this->htmlEngine->convertHtml($compiledHtml);
    }

    /**
     * Map data to a fillable PDF using the injected engine (e.g., PDFtk).
     *
     * @param  array<string, mixed>  $payload
     */
    public function generateFromFillablePdf(string $templatePath, array $payload): string
    {
        return $this->fillableEngine->fill($templatePath, $payload);
    }
}