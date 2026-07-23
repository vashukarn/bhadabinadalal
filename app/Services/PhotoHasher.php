<?php

namespace App\Services;

use Jenssegers\ImageHash\Hash;
use Jenssegers\ImageHash\ImageHash;
use Jenssegers\ImageHash\Implementations\PerceptualHash;
use Throwable;

class PhotoHasher
{
    private readonly ImageHash $hasher;

    public function __construct()
    {
        $this->hasher = new ImageHash(new PerceptualHash());
    }

    /**
     * Hash an image file (local path or readable stream) into a 64-bit hex
     * string. Returns null if hashing fails — we don't want photo dedup to
     * break uploads.
     */
    public function hash(string $path): ?string
    {
        try {
            return $this->hasher->hash($path)->toHex();
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Hamming distance between two hex hashes. 0 = identical, 64 = opposite.
     * Distances ≤ 6 indicate near-duplicate photos in practice.
     */
    public function distance(string $a, string $b): int
    {
        return Hash::fromHex($a)->distance(Hash::fromHex($b));
    }
}
