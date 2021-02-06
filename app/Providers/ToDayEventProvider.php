<?php

namespace App\Providers;

use App\MeetingRoster;
use Illuminate\Support\ServiceProvider;

use Illuminate\Contracts\View\Factory as ViewFactory;

class ToDayEventProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot(ViewFactory $view)
    {



        $view->composer('*', 'App\Http\ViewComposers\PatientMeetingCountComposer');

        // view()->composer('*', function ($view) use ($data) {
        //     $view->with($data);
        // });
    }
}
