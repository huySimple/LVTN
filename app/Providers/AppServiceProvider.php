<?php

namespace App\Providers;

use Illuminate\Foundation\Vite;
use Illuminate\Support\HtmlString;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(Vite::class, function () {
            return new class extends Vite {
                public function __invoke($entrypoints, $buildDirectory = null)
                {
                    $buildDirectory ??= $this->buildDirectory;

                    if ($this->isRunningHot() || is_file($this->manifestPath($buildDirectory))) {
                        return parent::__invoke($entrypoints, $buildDirectory);
                    }

                    $tags = [];
                    foreach ((array) $entrypoints as $entrypoint) {
                        $fullPath = base_path($entrypoint);
                        if ($this->isCssPath($entrypoint) && is_file($fullPath)) {
                            $url = asset($entrypoint) . '?v=' . filemtime($fullPath);
                            $tags[] = '<link rel="stylesheet" href="' . e($url) . '" />';
                        }
                    }

                    return new HtmlString(implode("\n", $tags));
                }
            };
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
