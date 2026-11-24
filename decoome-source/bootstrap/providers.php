<?php

return [
    App\Providers\AppServiceProvider::class,
    App\Providers\AuthServiceProvider::class,
    App\Providers\ConfigServiceProvider::class,
    App\Providers\ViewServiceProvider::class,
    Artesaos\SEOTools\Providers\SEOToolsServiceProvider::class,
    Spatie\Permission\PermissionServiceProvider::class,
    Custom\Providers\CustomServiceProvider::class,
];
