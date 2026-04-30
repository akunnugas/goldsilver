<?php

namespace App\Providers;

use App\Helpers\Quantum;
use Carbon\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Carbon::setLocale('id');

        Blade::directive('quantum', function (string $path) {
            return '<?php
                $url = Quantum::assets(' . $path . ');

                list($type) = explode(\'/\', ' . $path . ');

                switch ($type) {
                    case \'images\':
                        $expression = \'<img src="\' . $url . \'" alt="">\';
                        break;
                    case \'js\':
                    case \'jquery\':
                        $expression = \'<script type="text/javascript" src="\' . $url . \'"></script>\';
                        break;
                    case \'stylesheets\':
                        $expression = \'<link href="\' . $url . \'" rel="stylesheet">\';
                        break;
                    default:
                        $expression = $url;
                }

                echo $expression;
            ?>';
        });
    }
}
