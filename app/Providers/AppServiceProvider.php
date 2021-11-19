<?php

namespace App\Providers;

use App\Enums\CardState;
use Illuminate\Support\Facades\Schema;
use Intervention\Image\Image;
use Optix\Media\Facades\Conversion;
use Illuminate\Support\ServiceProvider;
use ConsoleTVs\Charts\Registrar as Charts;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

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

            /**
         * Paginate a standard Laravel Collection.
         *
         * @param int $perPage
         * @param int $total
         * @param int $page
         * @param string $pageName
         * @return array
         */
        Collection::macro('paginate', function ($perPage = 15, $total = null, $page = null, $pageName = 'page') {
            $page = $page ?: LengthAwarePaginator::resolveCurrentPage($pageName);

            return new LengthAwarePaginator(
                $this->forPage($page, $perPage),
                $total ?: $this->count(),
                $perPage,
                $page,
                [
                    'path' => LengthAwarePaginator::resolveCurrentPath(),
                    'pageName' => $pageName,
                ]
            );
        });
    }
}
