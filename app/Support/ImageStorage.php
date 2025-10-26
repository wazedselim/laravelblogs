<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\Drivers\Imagick\Driver as ImagickDriver;
use RuntimeException;

class ImageStorage
{
    /**
     * Always-resize upload (main + thumb).
     *
     * Options:
     *  - 'date_subfolders' => bool        default: false (flat folder)
     *  - 'ext'             => string|null e.g. 'webp' | 'jpg' | 'png' | 'avif' | null (auto from file)
     *  - 'main'            => [w,h]       default: [1200,1200]
     *  - 'main_quality'    => int         default: 90
     *  - 'thumb'           => [w,h]       default: [600,400]
     *  - 'thumb_quality'   => int         default: 80
     */
    public static function upload(UploadedFile $file, string $folder, array $options = []): array
    {
        // Require Intervention v3
        if (!class_exists(ImageManager::class)) {
            throw new RuntimeException("Intervention Image v3 not installed. Run: composer require intervention/image:^3.8");
        }

        // === Options / defaults ===
        $dateSub      = (bool)($options['date_subfolders'] ?? false); // flat by default
        $forceExt     = $options['ext'] ?? null;

        $mainSize     = $options['main'] ?? [1200, 1200];
        $mainQuality  = (int)($options['main_quality'] ?? 90);

        $thumbSize    = $options['thumb'] ?? [600, 400];
        $thumbQuality = (int)($options['thumb_quality'] ?? 80);

        // === Resolve extension & paths ===
        $extFromFile  = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $ext          = strtolower($forceExt ?: $extFromFile);

        $base = trim($folder, '/');          // e.g. 'users'
        if ($dateSub) {
            $base .= '/' . now()->format('Y/m');
        }

        $uuid      = (string) Str::uuid();
        $filename  = "{$uuid}.{$ext}";
        $imagePath = "{$base}/{$filename}";
        $thumbPath = "{$base}/thumbs/{$filename}";

        // === Manager (GD preferred fallback if Imagick missing) ===
        $driver  = extension_loaded('imagick') ? ImagickDriver::class : GdDriver::class;
        $manager = new ImageManager($driver);

        // === MAIN: resize → encode → store ===
        [$mw, $mh] = self::pair($mainSize, [1200, 1200]);
        $img = $manager->read($file->getRealPath())
                       ->scaleDown(width: $mw, height: $mh); // keep aspect, no upsize
        Storage::disk('public')->put($imagePath, self::encodeTo($img, $ext, $mainQuality));

        // === THUMB: resize → encode → store ===
        [$tw, $th] = self::pair($thumbSize, [600, 400]);
        $timg = $manager->read($file->getRealPath())
                        ->scaleDown(width: $tw, height: $th);
        Storage::disk('public')->put($thumbPath, self::encodeTo($timg, $ext, $thumbQuality));

        return [
            'image'     => $imagePath,   // e.g. users/uuid.jpg
            'thumb'    => $thumbPath,   // e.g. users/thumbs/uuid.jpg
            'filename' => $filename,
        ];
    }

    /**
     * Delete path(s) from public disk.
     * Accepts: string | ['path'=>..,'thumb'=>..] | ['a','b',...]
     */
    public static function delete(string|array|null $paths): void
    {
        if (empty($paths)) return;

        $list = is_array($paths) && array_key_exists('image', $paths)
            ? [$paths['image'] ?? null, $paths['thumb'] ?? null]
            : (is_array($paths) ? $paths : [$paths]);

        foreach ($list as $p) {
            if ($p && Storage::disk('public')->exists($p)) {
                Storage::disk('public')->delete($p);
            }
        }
    }

    // ---------- helpers ----------

    /** Encode to desired format (v3: cast EncodedImage to string). */
    private static function encodeTo(object $img, string $ext, int $quality): string
    {
        $ext = strtolower($ext);
        return match ($ext) {
            'webp'        => (string) $img->toWebp($quality),
            'png'         => (string) $img->toPng(),              // PNG ignores quality
            'avif'        => (string) $img->toAvif($quality),
            'jpg', 'jpeg' => (string) $img->toJpeg($quality),
            default       => (string) $img->toJpeg($quality),     // safe default
        };
    }

    /** Normalize [w,h] pair with fallback. */
    private static function pair(array $wh, array $fallback): array
    {
        $w = (int)($wh[0] ?? $fallback[0]);
        $h = (int)($wh[1] ?? $fallback[1]);
        return [$w ?: $fallback[0], $h ?: $fallback[1]];
    }
}
