<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Images
{
    /** Slaat een upload op als JPEG van max 2000px (lichter voor de server en snellere site). */
    public static function store(UploadedFile $file, string $dir = 'photos'): string
    {
        $name = $dir.'/'.date('Ymd').'-'.Str::random(8).'.jpg';
        $src = @imagecreatefromstring(file_get_contents($file->getRealPath()));
        if (! $src) {
            return $file->storeAs($dir, basename($name), 'public');
        }
        $src = self::orient($src, $file->getRealPath());
        [$w, $h] = [imagesx($src), imagesy($src)];
        $max = 2000;
        $k = min(1, $max / max($w, $h));
        $nw = (int) round($w * $k);
        $nh = (int) round($h * $k);
        $dst = imagecreatetruecolor($nw, $nh);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
        ob_start();
        imagejpeg($dst, null, 84);
        Storage::disk('public')->put($name, ob_get_clean());
        imagedestroy($src);
        imagedestroy($dst);

        return $name;
    }

    private static function orient(\GdImage $img, string $path): \GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $img;
        }
        $o = (@exif_read_data($path)['Orientation'] ?? 1);

        return match ($o) {
            3 => imagerotate($img, 180, 0),
            6 => imagerotate($img, -90, 0),
            8 => imagerotate($img, 90, 0),
            default => $img,
        };
    }

    public static function url(?string $path): string
    {
        return $path ? Storage::disk('public')->url($path) : '';
    }

    public static function delete(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'http')) {
            Storage::disk('public')->delete($path);
        }
    }
}
