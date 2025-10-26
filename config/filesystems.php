<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default filesystem disk that should be used
    | by the framework. The "local" disk, as well as a variety of cloud
    | based disks are available to your application for file storage.
    |
    */

    'default' => env('FILESYSTEM_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    |
    | Below you may configure as many filesystem disks as necessary, and you
    | may even configure multiple disks for the same driver. Examples for
    | most supported storage drivers are configured here for reference.
    |
    | Supported drivers: "local", "ftp", "sftp", "s3"
    |
    */

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app'),
            'throw' => false,
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL').'/storage',
            'visibility' => 'public',
            'throw' => false,
        ],
        
        'images' => [
            'driver' => 'local',
            'root' => storage_path('app/public/images'),
            'url' => env('APP_URL').'/images',
        ],

        
        'users_photo' => [
            'driver' => 'local',
            'root' => storage_path('app/public/images/users_photo'),
            'url' => env('APP_URL').'/images/users_photo',
        ],
        
        'writing_gambar' => [
            'driver' => 'local',
            'root' => storage_path('app/public/images/writing'),
            'url' => env('APP_URL').'/images/writing',
            'visibility' => 'public',
        ],

        'testimoni_gambar' => [
            'driver' => 'local',
            'root' => storage_path('app/public/images/testimoni'),
            'url' => env('APP_URL').'/images/testimoni',
            'visibility' => 'public',
        ],
        
        'albums' => [
            'driver' => 'local',
            'root' => storage_path('app/public/images/albums'),
            'url' => env('APP_URL').'/images/albums',
            'visibility' => 'public',
        ],
        
        'galleries' => [
            'driver' => 'local',
            'root' => storage_path('app/public/images/galleries'),
            'url' => env('APP_URL').'/images/galleries',
            'visibility' => 'public',
        ],
        
        'banner' => [
            'driver' => 'local',
            'root' => storage_path('app/public/images/banner'),
            'url' => env('APP_URL').'/images/banner',
            'visibility' => 'public',
        ],
        
        'link' => [
            'driver' => 'local',
            'root' => storage_path('app/public/images/link'),
            'url' => env('APP_URL').'/images/link',
            'visibility' => 'public',
        ],
        
        'hero_slider' => [
            'driver' => 'local',
            'root' => storage_path('app/public/images/hero_slider'),
            'url' => env('APP_URL').'/images/hero_slider',
            'visibility' => 'public',
        ],
        
        'unduhan' => [
            'driver' => 'local',
            'root' => storage_path('app/public/files/unduhan'),
            'url' => env('APP_URL').'/files/unduhan',
            'visibility' => 'public',
        ],
        
       

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw' => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Symbolic Links
    |--------------------------------------------------------------------------
    |
    | Here you may configure the symbolic links that will be created when the
    | `storage:link` Artisan command is executed. The array keys should be
    | the locations of the links and the values should be their targets.
    |
    */

    'links' => [
        // public_path('storage') => storage_path('app/public'),
        public_path('files') => storage_path('app/public/files'),
        public_path('images') => storage_path('app/public/images'),
    ],

];
