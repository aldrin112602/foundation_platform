<?php

namespace App\Foundation\Actions\Concerns;

trait AsAction
{
    public static function run(...$arguments): mixed
    {
        return app(static::class)->handle(...$arguments);
    }
}
