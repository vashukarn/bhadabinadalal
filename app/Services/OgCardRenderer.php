<?php

namespace App\Services;

use App\Models\Property;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Interfaces\ImageInterface;
use Intervention\Image\Typography\FontFactory;
use Illuminate\Support\Facades\Storage;
use Throwable;

class OgCardRenderer
{
    private const WIDTH = 1200;
    private const HEIGHT = 630;

    private ImageManager $manager;

    public function __construct()
    {
        $this->manager = new ImageManager(new Driver());
    }

    /**
     * Render the OG card for a property listing. Returns a public URL.
     * Cached to storage/app/public/og-cache/property-{id}-{updated_at}.jpg
     * so cache buster lives in the filename.
     */
    public function forProperty(Property $property): string
    {
        $key = 'og-cache/property-'.$property->id.'-'.$property->updated_at->timestamp.'.jpg';
        $disk = Storage::disk('public');
        if ($disk->exists($key)) {
            return $disk->url($key);
        }

        $img = $this->canvas($property->coverPhotoUrl());
        $brand = config('app.name', 'BhadaBinaDalal');
        $price = 'Rs. '.number_format($property->rent_npr).'/mo';
        $title = mb_strimwidth($property->title, 0, 60, '…');
        $address = $property->locality.', '.$property->city;

        $stats = $property->bedrooms.' bed · '.$property->bathrooms.' bath'
            . ($property->area_sqft ? ' · '.number_format($property->area_sqft).' sqft' : '');
        $this->drawText($img, $brand.'.', 60, 60, 38, '#22c55e');
        $this->drawText($img, $title, 60, 360, 52, '#ffffff', 1080, 'bold');
        $this->drawText($img, $address, 60, self::HEIGHT - 150, 28, '#cbd5e1');
        $this->drawText($img, $price, 60, self::HEIGHT - 100, 46, '#22c55e', 1080, 'bold');
        $this->drawText($img, $stats, self::WIDTH - 60 - 420, self::HEIGHT - 88, 24, '#e2e8f0');

        $disk->put($key, (string) $img->encodeUsingFileExtension('jpg', quality: 82));
        return $disk->url($key);
    }

    public function forLocality(string $name, int $count, ?int $minRent, ?int $maxRent): string
    {
        $slug = \Illuminate\Support\Str::slug($name);
        $key = 'og-cache/locality-'.$slug.'-'.$count.'.jpg';
        $disk = Storage::disk('public');
        if ($disk->exists($key)) {
            return $disk->url($key);
        }

        $img = $this->canvas(null);
        $brand = config('app.name', 'BhadaBinaDalal');
        $headline = 'Rent in '.$name;
        $sub = $count > 0
            ? $count.' direct-from-owner '.\Illuminate\Support\Str::plural('listing', $count).' on '.$brand
            : 'Be first to know when listings go live in '.$name;
        $range = ($minRent && $maxRent && $minRent !== $maxRent)
            ? 'Rs. '.number_format($minRent).' – Rs. '.number_format($maxRent).'/mo'
            : 'Direct from owners · No brokers';

        $this->drawText($img, $brand.'.', 60, 60, 38, '#22c55e');
        $this->drawText($img, $headline, 60, self::HEIGHT - 280, 84, '#ffffff', 1080, 'bold');
        $this->drawText($img, $sub, 60, self::HEIGHT - 160, 32, '#cbd5e1');
        $this->drawText($img, $range, 60, self::HEIGHT - 80, 38, '#22c55e', 1080, 'bold');

        $disk->put($key, (string) $img->encodeUsingFileExtension('jpg', quality: 82));
        return $disk->url($key);
    }

    private function canvas(?string $coverUrl): ImageInterface
    {
        try {
            if ($coverUrl) {
                $ctx = stream_context_create([
                    'http' => [
                        'user_agent' => 'BhadaBinaDalal-OG-Renderer/1.0',
                        'timeout' => 5,
                    ],
                ]);
                $payload = @file_get_contents($coverUrl, false, $ctx);
                if ($payload !== false && $payload !== '') {
                    $img = $this->manager->read($payload)->cover(self::WIDTH, self::HEIGHT);
                    $overlay = $this->manager->createImage(self::WIDTH, self::HEIGHT)->fill('000000');
                    $img->place($overlay, 'top-left', 0, 0, 65);
                    return $img;
                }
            }
        } catch (Throwable) {
            // fall through to solid background
        }
        return $this->manager->createImage(self::WIDTH, self::HEIGHT)->fill('0e1a14');
    }

    private function drawText(
        ImageInterface $img,
        string $text,
        int $x,
        int $y,
        int $size,
        string $color,
        int $wrap = 1080,
        string $weight = 'regular',
    ): void {
        $fontPath = $this->fontPath($weight);
        $img->text($text, $x, $y, function (FontFactory $font) use ($size, $color, $wrap, $fontPath) {
            $font->filename($fontPath);
            $font->size($size);
            $font->color($color);
            $font->align('left', 'top');
            $font->wrap($wrap);
            $font->lineHeight(1.1);
        });
    }

    private function fontPath(string $weight): string
    {
        $base = resource_path('fonts');
        $candidates = match ($weight) {
            'bold' => ['InstrumentSans-SemiBold.ttf', 'InstrumentSans-Regular.ttf'],
            default => ['InstrumentSans-Regular.ttf'],
        };
        foreach ($candidates as $name) {
            if (file_exists($base.'/'.$name)) {
                return $base.'/'.$name;
            }
        }
        // Fallback to any installed sans-serif so we always render something
        $fallbacks = [
            '/System/Library/Fonts/Helvetica.ttc',
            '/System/Library/Fonts/Supplemental/Arial.ttf',
            '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf',
        ];
        foreach ($fallbacks as $f) {
            if (file_exists($f)) return $f;
        }
        throw new \RuntimeException('No usable font found for OG card rendering.');
    }
}
