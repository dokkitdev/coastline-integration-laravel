<?php

return [

    'simpro_company_id' => env('SIMPRO_COMPANY_ID', 0),
    'simpro_webhook_secret' => env('SIMPRO_WEBHOOK_SECRET'),
    'simpro_customer_id' => env('SIMPRO_CUSTOMER_ID'),

    'simpro_asset_type_id' => env('SIMPRO_ASSET_TYPE_ID'),
    'simpro_asset_custom_field_id' => env('SIMPRO_ASSET_CUSTOM_FIELD_ID'),
    'simpro_asset_mot_custom_field_id' => env('SIMPRO_ASSET_MOT_CUSTOM_FIELD_ID', 1943),
    'simpro_asset_preceed_custom_field_id' => env('SIMPRO_ASSET_PRECEED_CUSTOM_FIELD_ID', 1912),
    'simpro_job_number_of_visits_custom_field_id' => env('SIMPRO_JOB_NUMBER_OF_VISITS_CUSTOM_FIELD_ID', 13),
    'simpro_job_subcontract_order_id_custom_field_id' => (int) env('SIMPRO_JOB_SUBCONTRACT_ORDER_ID_CUSTOM_FIELD_ID', 10),
    'cp12_job_do' => env('CP12_JOB_DO', false),
    'cp12_job_reparse' => env('CP12_JOB_REPARSE', false),
    'simpro_job_do' => env('SIMPRO_JOB_DO', false),
    'do_mot_update' => env('DO_MOT_UPDATE', true),

    'simpro_api_url' => env('SIMPRO_API_URL', 'https://fake.simro.api.url/'),
    'simpro_client_id' => env('SIMPRO_CLIENT_ID', 'fake_simpro_client_id'),
    'simpro_client_secret' => env('SIMPRO_CLIENT_SECRET', 'fake_simpro_client_secret'),
    'simpro_grant_type' => env('SIMPRO_GRANT_TYPE', 'client_credentials'),

    'service_connect_api_url' => env('SERVICE_CONNECT_API_URL', 'https://fake.service.connect.api.url/WS-API/'),
    'service_connect_username' => env('SERVICE_CONNECT_USERNAME', 'fake_service_connect_username'),
    'service_connect_password' => env('SERVICE_CONNECT_PASSWORD', 'fake_service_connect_password'),
    'service_connect_grant_type' => env('SERVICE_CONNECT_GRANT_TYPE', 'password'),
    'service_connect_response_time_map' => json_decode(
        env(
            'SERVICE_CONNECT_RESPONSE_TIME_MAP',
            json_encode([
                65 => [
                    'response_time_id' => '30 Planned Works',
                    'days' => 30,
                ],
                66 => [
                    'response_time_id' => '01 Day Emergency',
                    'hours' => 4,
                ],
                67 => [
                    'response_time_id' => '05 Day Urgent',
                    'days' => 1,
                ],
                68 => [
                    'response_time_id' => '20 Day Routine',
                    'days' => 20,
                ],
                'default' => [
                    'response_time_id' => '60 Planned Maint',
                    'days' => 60,
                ],
            ])
        ),
        true
    ),

    'blueflame_email' => env('BLUEFLAME_EMAIL'),
    'blueflame_cc_email' => env('BLUEFLAME_CC_EMAIL'),
    'blueflame_adminteam_email' => env('BLUEFLAME_ADMINTEAM_EMAIL', 'blueflame.adminteam@example.com'),

    'count_webhooks_handle' => env('COUNT_WEBHOOKS_HANDLE', 1000),

    'cp12_attachment_emails' => [
        'customer.satisfactionsurvey@coastlinehousing.co.uk',
        'ingest+coastline@tcwin.co.uk'
    ],

    'post_audit_attachments_emails' => explode(',', env('POST_AUDIT_ATTACHMENTS_EMAILS', 'ingest+coastline@tcwin.co.uk,customer.satisfactionsurvey@coastlinehousing.co.uk')),

    /*
    |--------------------------------------------------------------------------
    | Application Name
    |--------------------------------------------------------------------------
    |
    | This value is the name of your application. This value is used when the
    | framework needs to place the application's name in a notification or
    | any other location as required by the application or its packages.
    */

    'name' => env('APP_NAME', 'Laravel'),

    /*
    |--------------------------------------------------------------------------
    | Application Environment
    |--------------------------------------------------------------------------
    |
    | This value determines the "environment" your application is currently
    | running in. This may determine how you prefer to configure various
    | services your application utilizes. Set this in your ".env" file.
    |
    */

    'env' => env('APP_ENV', 'production'),

    /*
    |--------------------------------------------------------------------------
    | Application Debug Mode
    |--------------------------------------------------------------------------
    |
    | When your application is in debug mode, detailed error messages with
    | stack traces will be shown on every error that occurs within your
    | application. If disabled, a simple generic error page is shown.
    |
    */

    'debug' => env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | Application URL
    |--------------------------------------------------------------------------
    |
    | This URL is used by the console to properly generate URLs when using
    | the Artisan command line tool. You should set this to the root of
    | your application so that it is used when running Artisan tasks.
    |
    */

    'url' => env('APP_URL', 'http://localhost'),

    /*
    |--------------------------------------------------------------------------
    | Frontend URL
    |--------------------------------------------------------------------------
    |
    | This URL is used to generate link in a mail message "forgot password",
    | directing to the frontend restore password page.
    |
    */

    'frontend_url' => env('FRONTEND_URL', 'http://localhost'),

    /*
    |--------------------------------------------------------------------------
    | Application Timezone
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default timezone for your application, which
    | will be used by the PHP date and date-time functions. We have gone
    | ahead and set this to a sensible default for you out of the box.
    |
    */

    'timezone' => 'Europe/London',

    /*
    |--------------------------------------------------------------------------
    | Application Locale Configuration
    |--------------------------------------------------------------------------
    |
    | The application locale determines the default locale that will be used
    | by the translation service provider. You are free to set this value
    | to any of the locales which will be supported by the application.
    |
    */

    'locale' => 'en',

    /*
    |--------------------------------------------------------------------------
    | Application Fallback Locale
    |--------------------------------------------------------------------------
    |
    | The fallback locale determines the locale to use when the current one
    | is not available. You may change the value to correspond to any of
    | the language folders that are provided through your application.
    |
    */

    'fallback_locale' => 'en',

    /*
    |--------------------------------------------------------------------------
    | Encryption Key
    |--------------------------------------------------------------------------
    |
    | This key is used by the Illuminate encrypter service and should be set
    | to a random, 32 character string, otherwise these encrypted strings
    | will not be safe. Please do this before deploying an application!
    |
    */

    'key' => env('APP_KEY'),

    'cipher' => 'AES-256-CBC',

    /*
    |--------------------------------------------------------------------------
    | Logging Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure the log settings for your application. Out of
    | the box, Laravel uses the Monolog PHP logging library. This gives
    | you a variety of powerful log handlers / formatters to utilize.
    |
    | Available Settings: "single", "daily", "syslog", "errorlog"
    |
    */

    'log' => env('APP_LOG', 'single'),

    'log_level' => env('APP_LOG_LEVEL', 'debug'),

    /*
    |--------------------------------------------------------------------------
    | Autoloaded Service Providers
    |--------------------------------------------------------------------------
    |
    | The service providers listed here will be automatically loaded on the
    | request to your application. Feel free to add your own services to
    | this array to grant expanded functionality to your applications.
    |
    */

    'providers' => [

        /*
         * Laravel Framework Service Providers...
         */
        Illuminate\Auth\AuthServiceProvider::class,
        Illuminate\Broadcasting\BroadcastServiceProvider::class,
        Illuminate\Bus\BusServiceProvider::class,
        Illuminate\Cache\CacheServiceProvider::class,
        Illuminate\Foundation\Providers\ConsoleSupportServiceProvider::class,
        Illuminate\Cookie\CookieServiceProvider::class,
        Illuminate\Database\DatabaseServiceProvider::class,
        Illuminate\Encryption\EncryptionServiceProvider::class,
        Illuminate\Filesystem\FilesystemServiceProvider::class,
        Illuminate\Foundation\Providers\FoundationServiceProvider::class,
        Illuminate\Hashing\HashServiceProvider::class,
        Illuminate\Mail\MailServiceProvider::class,
        Illuminate\Notifications\NotificationServiceProvider::class,
        Illuminate\Pagination\PaginationServiceProvider::class,
        Illuminate\Pipeline\PipelineServiceProvider::class,
        Illuminate\Queue\QueueServiceProvider::class,
        Illuminate\Redis\RedisServiceProvider::class,
        Illuminate\Auth\Passwords\PasswordResetServiceProvider::class,
        Illuminate\Session\SessionServiceProvider::class,
        Illuminate\Translation\TranslationServiceProvider::class,
        Illuminate\Validation\ValidationServiceProvider::class,
        Illuminate\View\ViewServiceProvider::class,

        /*
         * Package Service Providers...
         */
        Laravel\Tinker\TinkerServiceProvider::class,
        RonasIT\Support\HelpersServiceProvider::class,
        RonasIT\Support\EntityGeneratorServiceProvider::class,
        RonasIT\Support\AutoDoc\AutoDocServiceProvider::class,
        RonasIT\Support\DataCollectors\RemoteDataCollectorServiceProvider::class,
        Fruitcake\Cors\CorsServiceProvider::class,
        Barryvdh\LaravelIdeHelper\IdeHelperServiceProvider::class,
        Tymon\JWTAuth\Providers\LaravelServiceProvider::class,

        /*
         * Application Service Providers...
         */
        App\Providers\AppServiceProvider::class,
        App\Providers\AuthServiceProvider::class,
        // App\Providers\BroadcastServiceProvider::class,
        App\Providers\EventServiceProvider::class,
        App\Providers\RouteServiceProvider::class,

    ],

    /*
    |--------------------------------------------------------------------------
    | Class Aliases
    |--------------------------------------------------------------------------
    |
    | This array of class aliases will be registered when this application
    | is started. However, feel free to register as many as you wish as
    | the aliases are "lazy" loaded so they don't hinder performance.
    |
    */

    'aliases' => [

        'App' => Illuminate\Support\Facades\App::class,
        'Artisan' => Illuminate\Support\Facades\Artisan::class,
        'Auth' => Illuminate\Support\Facades\Auth::class,
        'Blade' => Illuminate\Support\Facades\Blade::class,
        'Broadcast' => Illuminate\Support\Facades\Broadcast::class,
        'Bus' => Illuminate\Support\Facades\Bus::class,
        'Cache' => Illuminate\Support\Facades\Cache::class,
        'Config' => Illuminate\Support\Facades\Config::class,
        'Cookie' => Illuminate\Support\Facades\Cookie::class,
        'Crypt' => Illuminate\Support\Facades\Crypt::class,
        'DB' => Illuminate\Support\Facades\DB::class,
        'Eloquent' => Illuminate\Database\Eloquent\Model::class,
        'Event' => Illuminate\Support\Facades\Event::class,
        'File' => Illuminate\Support\Facades\File::class,
        'Gate' => Illuminate\Support\Facades\Gate::class,
        'Hash' => Illuminate\Support\Facades\Hash::class,
        'Lang' => Illuminate\Support\Facades\Lang::class,
        'Log' => Illuminate\Support\Facades\Log::class,
        'Mail' => Illuminate\Support\Facades\Mail::class,
        'Notification' => Illuminate\Support\Facades\Notification::class,
        'Password' => Illuminate\Support\Facades\Password::class,
        'Queue' => Illuminate\Support\Facades\Queue::class,
        'Redirect' => Illuminate\Support\Facades\Redirect::class,
        'Redis' => Illuminate\Support\Facades\Redis::class,
        'Request' => Illuminate\Support\Facades\Request::class,
        'Response' => Illuminate\Support\Facades\Response::class,
        'Route' => Illuminate\Support\Facades\Route::class,
        'Schema' => Illuminate\Support\Facades\Schema::class,
        'Session' => Illuminate\Support\Facades\Session::class,
        'Storage' => Illuminate\Support\Facades\Storage::class,
        'URL' => Illuminate\Support\Facades\URL::class,
        'Validator' => Illuminate\Support\Facades\Validator::class,
        'View' => Illuminate\Support\Facades\View::class,
        'Yaml' => Symfony\Component\Yaml\Yaml::class
    ],

];
