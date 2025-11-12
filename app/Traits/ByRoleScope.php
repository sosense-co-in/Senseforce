<?php

namespace App\Traits;
use App\Scopes\CreatedByScope;

trait ByRoleScope
{

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope(new CreatedByScope);
    }
}

