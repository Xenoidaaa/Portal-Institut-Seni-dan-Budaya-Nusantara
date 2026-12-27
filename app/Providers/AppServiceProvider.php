<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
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
        View::composer('*', function ($view) {
            $settings = View::shared('siteSettings');

            if (! is_array($settings)) {
                $stored = [];

                try {
                    if (Schema::hasTable('site_settings')) {
                        $stored = SiteSetting::query()->pluck('value', 'key')->all();
                    }
                } catch (\Throwable) {
                    $stored = [];
                }

                $defaults = [
                    'institution_name' => 'Institut Seni dan Budaya Nusantara',
                    'institution_short_name' => 'ISBN',
                    'hero_title' => 'Merawat Tradisi, Merayakan Ekspresi Kontemporer',
                    'hero_description' => 'Ruang tumbuh bagi seniman, perancang, dan peneliti budaya yang menjembatani kearifan lokal Nusantara dengan wacana seni rupa, pertunjukan, dan media masa kini.',
                    'hero_image' => 'images/hero-exhibition.jpg',
                    'rector_name' => 'Prof. Dr. Aris Munandar, M.Sn.',
                    'rector_position' => 'Rektor Institut Seni dan Budaya Nusantara',
                    'rector_portrait' => 'images/rector-portrait.jpg',
                    'rector_quote' => '',
                    'rector_greeting' => '',
                    'vision' => '',
                    'mission_1' => '',
                    'mission_2' => '',
                    'mission_3' => '',
                    'address' => '',
                    'phone' => '',
                    'email' => '',
                    'gallery_hours' => '',
                    'gallery_closed' => '',
                    'instagram_url' => '',
                    'youtube_url' => '',
                ];

                $settings = array_merge($defaults, array_filter($stored, fn ($value) => $value !== null));

                View::share('siteSettings', $settings);
            }

            $view->with('siteSettings', $settings);
        });
    }
}
