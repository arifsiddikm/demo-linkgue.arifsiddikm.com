<?php
namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Paginator::defaultView('vendor.pagination.tailwind');
        Paginator::defaultSimpleView('vendor.pagination.tailwind');

        // Fix setLocale issue
        if (function_exists('setlocale')) {
            setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'id');
        }

        // Ensure storage subdirectories exist
        foreach (['avatars', 'backgrounds', 'link-images'] as $dir) {
            $path = storage_path('app/public/'.$dir);
            if (!is_dir($path)) {
                mkdir($path, 0755, true);
            }
        }
    }
}
