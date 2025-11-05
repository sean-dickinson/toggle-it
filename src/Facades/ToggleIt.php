<?php

namespace BTP\ToggleIt\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \BTP\ToggleIt\ToggleIt
 */
class ToggleIt extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \BTP\ToggleIt\ToggleIt::class;
    }
}
