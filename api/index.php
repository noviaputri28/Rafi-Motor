<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$onVercel = getenv('VERCEL') !== false;
$projectRoot = dirname(__DIR__);
$storagePath = '/tmp/axima-erp-storage';
$runtimeDatabase = '/tmp/axima-erp.sqlite';

if ($onVercel) {
    $defaults = [
        'APP_ENV' => 'production',
        'APP_DEBUG' => 'false',
        'APP_NAME' => 'Axima ERP',
        'APP_TIMEZONE' => 'Asia/Makassar',
        'APP_LOCALE' => 'id',
        'APP_FALLBACK_LOCALE' => 'en',
        'APP_FAKER_LOCALE' => 'id_ID',
        'LOG_CHANNEL' => 'stderr',
        'LOG_LEVEL' => 'error',
        'CACHE_STORE' => 'array',
        'SESSION_DRIVER' => 'cookie',
        'SESSION_ENCRYPT' => 'true',
        'SESSION_SECURE_COOKIE' => 'true',
        'SESSION_SAME_SITE' => 'lax',
        'QUEUE_CONNECTION' => 'sync',
        'DB_CONNECTION' => 'sqlite',
        'DB_DATABASE' => $runtimeDatabase,
        'DB_FOREIGN_KEYS' => 'true',
        'FILESYSTEM_DISK' => 'local',
        'MAIL_MAILER' => 'log',
        'BROADCAST_CONNECTION' => 'log',
        'APP_PACKAGES_CACHE' => $storagePath.'/bootstrap-cache/packages.php',
        'APP_SERVICES_CACHE' => $storagePath.'/bootstrap-cache/services.php',
        'APP_CONFIG_CACHE' => $storagePath.'/bootstrap-cache/config.php',
        'APP_ROUTES_CACHE' => $storagePath.'/bootstrap-cache/routes-v7.php',
        'APP_EVENTS_CACHE' => $storagePath.'/bootstrap-cache/events.php',
    ];

    foreach ($defaults as $name => $value) {
        if (getenv($name) === false || getenv($name) === '') {
            putenv("{$name}={$value}");
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }

    if (! getenv('APP_KEY')) {
        $seed = getenv('VERCEL_URL') ?: ($_SERVER['HTTP_X_FORWARDED_HOST'] ?? $_SERVER['HTTP_HOST'] ?? 'axima-erp');
        $key = 'base64:'.base64_encode(hash('sha256', 'axima-erp-demo-key:'.$seed, true));

        putenv("APP_KEY={$key}");
        $_ENV['APP_KEY'] = $key;
        $_SERVER['APP_KEY'] = $key;
    }

    if (! getenv('APP_URL')) {
        $host = $_SERVER['HTTP_X_FORWARDED_HOST'] ?? $_SERVER['HTTP_HOST'] ?? getenv('VERCEL_URL');
        $scheme = $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? 'https';
        $url = $host ? "{$scheme}://{$host}" : 'https://axima-erp.vercel.app';

        putenv("APP_URL={$url}");
        $_ENV['APP_URL'] = $url;
        $_SERVER['APP_URL'] = $url;
    }

    foreach ([
        'app/private',
        'app/public',
        'bootstrap-cache',
        'framework/cache/data',
        'framework/sessions',
        'framework/views',
        'logs',
    ] as $directory) {
        $path = $storagePath.'/'.$directory;

        if (! is_dir($path)) {
            mkdir($path, 0777, true);
        }
    }

    $demoDatabase = $projectRoot.'/database/vercel.sqlite';

    if (is_file($demoDatabase) && ! is_file($runtimeDatabase)) {
        $temporary = $runtimeDatabase.'.'.getmypid().'.tmp';

        if (copy($demoDatabase, $temporary) && ! @rename($temporary, $runtimeDatabase)) {
            @unlink($temporary);
        }
    }

    $copyDirectory = function (string $source, string $destination) use (&$copyDirectory): void {
        if (! is_dir($source)) {
            return;
        }

        if (! is_dir($destination)) {
            mkdir($destination, 0777, true);
        }

        $items = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($source, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::SELF_FIRST,
        );

        foreach ($items as $item) {
            $target = $destination.'/'.$items->getSubPathname();

            if ($item->isDir()) {
                if (! is_dir($target)) {
                    mkdir($target, 0777, true);
                }

                continue;
            }

            if (! file_exists($target)) {
                copy($item->getPathname(), $target);
            }
        }
    };

    $copyDirectory($projectRoot.'/database/seed-assets/public', $storagePath.'/app/public');
    $copyDirectory($projectRoot.'/database/seed-assets/private', $storagePath.'/app/private');
}

if (file_exists($maintenance = $projectRoot.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $projectRoot.'/vendor/autoload.php';

/** @var Application $app */
$app = require_once $projectRoot.'/bootstrap/app.php';

if ($onVercel) {
    $app->useStoragePath($storagePath);
}

$app->handleRequest(Request::capture());
