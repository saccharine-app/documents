<?php

namespace Workbench\Database\Seeders;

use Illuminate\Database\Seeder;
use Saccharine\Templates\Models\TemplateCategory;
use Saccharine\Templates\Models\Template;
use Saccharine\Templates\Models\TemplateVersion;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed a document category, template, and a published version so the
     * `activeVersion()` temporal logic and the Filament pages have data to
     * render inside Workbench and in integration tests.
     */
    public function run(): void
    {
        $category = TemplateCategory::firstOrCreate(
            ['name' => 'Workbench Contracts'],
        );

        $template = Template::firstOrCreate(
            [
                'template_category_id' => $category->id,
                'name' => 'Workbench NDA',
            ],
            ['is_active' => true],
        );

        $template->versions()->firstOrCreate(
            [
                'version_number' => 1,
            ],
            [
                'status' => 'published',
                'driver' => 'blade',
                'content' => '...',
                'effective_from' => null,
                'effective_until' => null,
                'resolver_class' => null,
            ],
        );
    }
}
