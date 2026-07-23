<?php

namespace App\Support;

/**
 * Minimal geohash encoder for duplicate-listing detection. Precision 7
 * (default) ≈ 150m × 150m grid — small enough to bucket the same building,
 * large enough to tolerate GPS jitter. Same geohash + same bedroom count by
 * different owners is a strong signal of cross-account broker re-posting.
 */
class Geohash
{
    private const BASE32 = '0123456789bcdefghjkmnpqrstuvwxyz';

    public static function encode(float $lat, float $lng, int $length = 7): string
    {
        $latRange = [-90.0, 90.0];
        $lngRange = [-180.0, 180.0];
        $isLng = true;
        $bit = 0;
        $ch = 0;
        $hash = '';

        while (strlen($hash) < $length) {
            if ($isLng) {
                $mid = ($lngRange[0] + $lngRange[1]) / 2;
                if ($lng >= $mid) {
                    $ch |= 1 << (4 - $bit);
                    $lngRange[0] = $mid;
                } else {
                    $lngRange[1] = $mid;
                }
            } else {
                $mid = ($latRange[0] + $latRange[1]) / 2;
                if ($lat >= $mid) {
                    $ch |= 1 << (4 - $bit);
                    $latRange[0] = $mid;
                } else {
                    $latRange[1] = $mid;
                }
            }
            $isLng = !$isLng;
            if (++$bit === 5) {
                $hash .= self::BASE32[$ch];
                $bit = 0;
                $ch = 0;
            }
        }

        return $hash;
    }
}
