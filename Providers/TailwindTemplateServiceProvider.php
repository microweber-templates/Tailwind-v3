<?php

namespace Templates\Tailwind\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class TailwindTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Tailwind';

    protected string $moduleNameLower = 'tailwind';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
