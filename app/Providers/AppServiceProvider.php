<?php

namespace App\Providers;

use Illuminate\Database\Schema\Blueprint;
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
       //load migration
        $this->bootMigrations();

        //add metadata for migration
    }

    private function bootMigrations(): void {
        // load migration from modules
        foreach (glob(app_path('Modules/*/Database/Migrations')) as $path) {
            $this->loadMigrationsFrom($path);
        }

        //define metadata column of migration
        Blueprint::macro('metadataColumns', function (): void {
            /** @var Blueprint $this */
            $this->boolean('is_active')->default(true);
            $this->unsignedBigInteger('user_name_created')->nullable();
            $this->unsignedBigInteger('user_name_updated')->nullable();
        });
    }
}
