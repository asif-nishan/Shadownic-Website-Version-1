<?php

namespace App\Providers;

use App\Support\SiteContent;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Default values are used before the database is migrated.
        $site = [
            'name' => 'Shadownic Soft',
            'tagline' => 'Our Effort, Your Business.',
            'logo' => null,
            'footer_logo' => null,
            'favicon' => null,

            'phone' => '+880-1XXXXXXXXX',
            'email' => 'info@shadownicsoft.com',
            'address' => 'Dhaka, Bangladesh',

            'facebook' => null,
            'linkedin' => null,
            'youtube' => null,

            'adsense' => null,

            'meta_description' =>
                'Business software and automation solutions.',

            'hero_title' => null,
            'hero_text' => null,

            'about_text' => '',
            'mission' => '',
            'vision' => '',
            'career_text' => '',
            'footer_text' => '',
            'contact_intro' => '',
            'privacy_policy' => '',
            'terms_conditions' => '',
        ];

        /*
        |--------------------------------------------------------------------------
        | Load dynamic settings only when the table exists
        |--------------------------------------------------------------------------
        |
        | This is important because AppServiceProvider is loaded when running
        | artisan commands such as migrate, migrate:fresh and package:discover.
        |
        */

        try {
            if (Schema::hasTable('site_settings')) {
                $site = [
                    'name' => SiteContent::setting(
                        'site_name',
                        'Shadownic Soft'
                    ),

                    'tagline' => SiteContent::setting(
                        'site_tagline',
                        'Our Effort, Your Business.'
                    ),

                    'logo' => SiteContent::setting('logo'),

                    'footer_logo' => SiteContent::setting('footer_logo'),

                    'favicon' => SiteContent::setting('favicon'),

                    'phone' => SiteContent::setting(
                        'contact_phone',
                        '+880-1XXXXXXXXX'
                    ),

                    'email' => SiteContent::setting(
                        'contact_email',
                        'info@shadownicsoft.com'
                    ),

                    'address' => SiteContent::setting(
                        'contact_address',
                        'Dhaka, Bangladesh'
                    ),

                    'facebook' => SiteContent::setting(
                        'social_facebook'
                    ),

                    'linkedin' => SiteContent::setting(
                        'social_linkedin'
                    ),

                    'youtube' => SiteContent::setting(
                        'social_youtube'
                    ),

                    'adsense' => SiteContent::setting(
                        'adsense_code'
                    ),

                    'meta_description' => SiteContent::setting(
                        'meta_description',
                        'Business software and automation solutions.'
                    ),

                    'hero_title' => SiteContent::setting(
                        'hero_title'
                    ),

                    'hero_text' => SiteContent::setting(
                        'hero_text'
                    ),

                    'about_text' => SiteContent::setting(
                        'about_text',
                        ''
                    ),

                    'mission' => SiteContent::setting(
                        'mission',
                        ''
                    ),

                    'vision' => SiteContent::setting(
                        'vision',
                        ''
                    ),

                    'career_text' => SiteContent::setting(
                        'career_text',
                        ''
                    ),

                    'footer_text' => SiteContent::setting(
                        'footer_text',
                        ''
                    ),

                    'contact_intro' => SiteContent::setting(
                        'contact_intro',
                        ''
                    ),

                    'privacy_policy' => SiteContent::setting(
                        'privacy_policy',
                        ''
                    ),

                    'terms_conditions' => SiteContent::setting(
                        'terms_conditions',
                        ''
                    ),
                ];
            }
        } catch (\Throwable $e) {
            // Database may not be migrated yet.
            // Keep default values so Artisan can continue.
        }

        View::share('site', $site);
    }
}