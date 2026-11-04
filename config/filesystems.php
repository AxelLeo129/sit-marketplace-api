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

    // Disco para imágenes (productos, avatares, logos): "public" en local
    // o "firebase" para Cloud Storage for Firebase.
    'media_disk' => env('MEDIA_DISK', 'public'),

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
            'root' => storage_path('app/private'),
            'serve' => true,
            'throw' => false,
            'report' => false,
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => rtrim(env('APP_URL', 'http://localhost'), '/').'/storage',
            'visibility' => 'public',
            'throw' => false,
            'report' => false,
        ],

        // Cloud Storage for Firebase (driver registrado en AppServiceProvider).
        'firebase' => [
            'driver' => 'firebase',
            'project_id' => env('FIREBASE_PROJECT_ID'),
            // p. ej. "mi-proyecto.firebasestorage.app"
            'bucket' => env('FIREBASE_STORAGE_BUCKET'),
            // JSON de la cuenta de servicio. Nunca se versiona. Una ruta relativa se toma
            // desde la raíz del proyecto (en peticiones web el directorio actual es public/).
            'credentials' => (function (string $path): string {
                $isAbsolute = str_starts_with($path, '/') || preg_match('/^[A-Za-z]:[\\\\\/]/', $path);

                return $isAbsolute ? $path : base_path($path);
            })(env('FIREBASE_CREDENTIALS', 'storage/app/private/firebase-credentials.json')),
            // En servidores sin archivos propios (Railway), el JSON en base64 (o tal cual)
            // en una variable de entorno. Si está definida, tiene prioridad sobre el archivo.
            'credentials_json' => env('FIREBASE_CREDENTIALS_JSON'),
            'throw' => true,
            'report' => false,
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
            'report' => false,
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
        public_path('storage') => storage_path('app/public'),
    ],

];
