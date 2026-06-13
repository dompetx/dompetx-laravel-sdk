<?php

namespace DompetX\Laravel\Facades;

use Illuminate\Support\Facades\Facade;

class DompetX extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'dompetx';
    }
}
