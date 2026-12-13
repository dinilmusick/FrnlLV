<?php

declare(strict_types=1);

namespace FrnlLV;

use Illuminate\Support\ServiceProvider;

final class FrnlLVServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(StateStore::class, static fn (): StateStore => new StateStore());
    }

    public function boot(): void
    {
    }
}
