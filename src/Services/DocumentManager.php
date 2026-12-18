<?php

namespace Saccharine\Documents\Services;

use Illuminate\Database\Eloquent\Model;
use Saccharine\Documents\Models\Document;
use Saccharine\Templates\Models\Template;
use Saccharine\Templates\Support\TemplateContext;

class DocumentManager
{
    public function __construct(
        protected DocumentEngine $engine,
    ) {}

    /**
     * ORCHESTRATION STUB: The primary entry point for the host application.
     *
     * @param  array<string, mixed>  $input
     */
    public function generateAndStore(
        Model $targetModel,
        string $templateId,
        ?TemplateContext $context = null,
        array $input = [],
    ): Document {
        // TODO: 1. Temporal Resolution
        // $template = Template::findOrFail($templateId);
        // $version = $template->activeVersion();

        // TODO: 2. Hydrate & Render
        // $pdfBytes = $this->engine->renderVersion($version, $context, $input);

        // TODO: 3. Store artifact to disk

        // TODO: 4. Persist Document ledger record with template_version_id
        // and morph-attach to $targetModel.

        throw new \Exception('DocumentManager::generateAndStore is not yet implemented.');
    }
}