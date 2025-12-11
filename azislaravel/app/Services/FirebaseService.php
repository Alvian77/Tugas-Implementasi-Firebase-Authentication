<?php

namespace App\Services;

use Kreait\Firebase\Factory;
use Kreait\Firebase\Auth as FirebaseAuth;
use Kreait\Firebase\Exception\Auth\FailedToVerifyToken;

class FirebaseService
{
    protected FirebaseAuth $auth;

    public function __construct()
    {
        $credentialsPath = storage_path('app/projectberita-ca6e0-firebase-adminsdk-fbsvc-489dd31424.json');
        
        $factory = (new Factory)->withServiceAccount($credentialsPath);
        $this->auth = $factory->createAuth();
    }

    /**
     * Verify Firebase ID token
     *
     * @param string $idToken
     * @return array|null Returns user data if valid, null if invalid
     */
    public function verifyIdToken(string $idToken): ?array
    {
        try {
            $verifiedIdToken = $this->auth->verifyIdToken($idToken);
            
            return [
                'uid' => $verifiedIdToken->claims()->get('sub'),
                'email' => $verifiedIdToken->claims()->get('email'),
                'name' => $verifiedIdToken->claims()->get('name') ?? $verifiedIdToken->claims()->get('email'),
                'email_verified' => $verifiedIdToken->claims()->get('email_verified', false),
            ];
        } catch (FailedToVerifyToken $e) {
            \Log::error('Firebase token verification failed: ' . $e->getMessage());
            return null;
        } catch (\Exception $e) {
            \Log::error('Firebase error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get Firebase Auth instance
     *
     * @return FirebaseAuth
     */
    public function auth(): FirebaseAuth
    {
        return $this->auth;
    }
}
