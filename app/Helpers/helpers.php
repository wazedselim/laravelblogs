<?php

use App\Support\ImageStorage;
use Illuminate\Http\UploadedFile;

if (! function_exists('upload_image')) {
    function upload_image(UploadedFile $file, string $folder, array $options = []): array
    {
        return ImageStorage::upload($file, $folder, $options);
    }
}

if (! function_exists('delete_image')) {
    function delete_image(string|array|null $paths): void
    {
        ImageStorage::delete($paths);
    }
}

if (! function_exists('set_active')) {
    function set_active($patterns, $class = 'active') {
        foreach ((array) $patterns as $pattern) {
            if (request()->routeIs($pattern) || request()->is($pattern)) {
                return $class;
            }
        }
        return '';
    }
}

if (! function_exists('get_settings')) {
    function get_settings() {
        $settings = DB::table('settings')->first();
        return $settings;
    }
}

if (! function_exists('isAdmin')) {
    function isAdmin() {
        if (Auth::user() && Auth::user()->role == 'admin') {
            return true;
        }
        return false;
    }
}

if (! function_exists('isUser')) {
    function isUser() {
        if (Auth::user() && Auth::user()->role == 'user') {
            return true;
        }
        return false;
    }
}

function pre($data): void
{
    if ($data instanceof Collection) {
        $data = $data->toArray();
    } elseif ($data instanceof Model) {
        $data = $data->toArray();
    }

    header('Content-Type: application/json');
    echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}
