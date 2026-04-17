<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event; 
use Illuminate\Auth\Events\Login; 
use App\Listeners\EnviarCorreoLoginListener; 

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        
    }
}