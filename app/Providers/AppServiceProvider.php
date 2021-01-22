<?php

namespace App\Providers;

use App\Enums\CardState;
use Illuminate\Support\Facades\Schema;
use Intervention\Image\Image;
use Optix\Media\Facades\Conversion;
use Illuminate\Support\ServiceProvider;
use ConsoleTVs\Charts\Registrar as Charts;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(Charts $charts)
    {
        Schema::defaultStringLength(191);

        Conversion::register('thumbnail', function (Image $image) {
            return $image->fit(150, 150);
        });

        $charts->register([
            \App\Charts\GeneralChart::class
        ]);

        view()->share('cardStates', array_merge(['ALL' => 'All'], collect(CardState::getKeys())->combine(CardState::getValues())->toArray()));
    }
}
