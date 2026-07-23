<?php

namespace App\Services\Firebase;

use Kreait\Firebase\Auth as FirebaseAuth;
use Kreait\Firebase\Exception\Auth\FailedToVerifyToken;
use Kreait\Firebase\Factory;
use RuntimeException;

class FirebaseAuthService
{
    private ?FirebaseAuth $auth = null;

    public function isEnabled(): bool
    {
        return (bool) config('firebase.enabled');
    }

    public function auth(): FirebaseAuth
    {
        if ($this->auth) {
            return $this->auth;
        }

        $factory = new Factory();

        $path = config('firebase.credentials.path');
        $json = config('firebase.credentials.json');

        if ($path) {
            $factory = $factory->withServiceAccount($path);
        } elseif ($json) {
            $factory = $factory->withServiceAccount(json_decode($json, true));
        } else {
            throw new RuntimeException('Firebase credentials not configured. Set FIREBASE_CREDENTIALS_PATH or FIREBASE_CREDENTIALS_JSON.');
        }

        return $this->auth = $factory->createAuth();
    }

    /**
     * Verify a Firebase ID token and return its parsed claims.
     * The caller should also check the phone_number claim matches the user.
     *
     * @return array{phone_number?:string, uid:string, sub:string}
     */
    public function verifyIdToken(string $idToken): array
    {
        try {
            $verified = $this->auth()->verifyIdToken($idToken);
        } catch (FailedToVerifyToken $e) {
            throw new RuntimeException('Invalid Firebase token: '.$e->getMessage());
        }

        return [
            'uid' => $verified->claims()->get('sub'),
            'phone_number' => $verified->claims()->get('phone_number'),
            'firebase' => $verified->claims()->get('firebase'),
        ];
    }
}
