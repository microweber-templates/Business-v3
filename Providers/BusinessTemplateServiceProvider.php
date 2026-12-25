<?php

namespace Templates\Business\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class BusinessTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Business';

    protected string $moduleNameLower = 'business';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
