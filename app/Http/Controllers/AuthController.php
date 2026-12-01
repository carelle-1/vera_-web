<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Firebase\Contract\Auth;
use Kreait\Firebase\Contract\Database;
use Illuminate\Support\Facades\Auth as LaravelAuth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Synchronise l'authentification Firebase avec Laravel
     */
    public function syncFirebaseAuth(Request $request)
    {
        try {
            $idToken = $request->input('idToken');

            if (!$idToken) {
                return response()->json(['error' => 'Token requis'], 400);
            }

            /** @var Auth $auth */
            $auth = app('firebase.auth');
            $verifiedIdToken = $auth->verifyIdToken($idToken);
            
            $uid = $verifiedIdToken->claims()->get('sub');
            $email = $verifiedIdToken->claims()->get('email');

            /** @var Database $database */
            $database = app('firebase.database');
            $userRef = $database->getReference('users/' . $uid);
            $userData = $userRef->getSnapshot()->getValue();

            if (!$userData) {
                $userRef = $database->getReference('users/users/' . $uid);
                $userData = $userRef->getSnapshot()->getValue();
            }

            if (!$userData) {
                $fullName = $email ? explode('@', $email)[0] : 'Utilisateur';
                $parts = explode(' ', $fullName);
                $newUser = [
                    'firstName' => $parts[0] ?? '',
                    'lastName' => count($parts) > 1 ? implode(' ', array_slice($parts, 1)) : '',
                    'fullName' => $fullName,
                    'email' => $email,
                    'role' => 'chercheur_emploi',
                    'createdAt' => Database::SERVER_TIMESTAMP,
                ];
                $database->getReference('users/' . $uid)->set($newUser);
                $userData = $newUser;
            }

            $role = strtolower($userData['role'] ?? 'chercheur_emploi');
            $name = trim(($userData['fullName'] ?? ($userData['firstName'] ?? '') . ' ' . ($userData['lastName'] ?? '')));

            // Synchronise ou crée l'utilisateur dans la BD Laravel
            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name ?: $email,
                    'password' => bcrypt(uniqid()), // Mot de passe aléatoire car utilisateur Firebase
                    'role' => $role,
                ]
            );

            // Crée une session Laravel
            LaravelAuth::login($user, remember: true);

            return response()->json([
                'success' => true,
                'role' => $role,
                'redirect' => match ($role) {
                    'admin' => '/admin',
                    'entreprise' => '/entreprise',
                    default => '/tableau-de-bord',
                }
            ]);
        } catch (\Exception $e) {
            \Log::error('Firebase sync error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Envoie un code de vérification à 6 caractères par email
     */
    public function sendVerificationCode(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $email = $request->input('email');
        $code = Str::upper(Str::random(6)); // 6 caractères alphanumériques

        // Stocker le code en cache avec expiration 10 min
        Cache::put("verify_code_{$email}", $code, now()->addMinutes(10));

        // Envoyer l'email
        try {
            Mail::raw("Votre code de vérification VERA : {$code}\n\nCe code expire dans 10 minutes.", function ($message) use ($email) {
                $message->to($email)
                    ->subject('Code de vérification VERA');
            });
        } catch (\Exception $e) {
            \Log::error('Email verification send error: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur envoi email'], 500);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Vérifie le code de vérification email
     */
    public function verifyEmailCode(Request $request)
    {
        $request->validate(['email' => 'required|email', 'code' => 'required|string|size:6']);

        $email = $request->input('email');
        $code = Str::upper($request->input('code'));
        $storedCode = Cache::get("verify_code_{$email}");

        if (!$storedCode || $storedCode !== $code) {
            return response()->json(['success' => false, 'error' => 'Code invalide ou expiré.'], 400);
        }

        // Marquer l'email comme vérifié
        $user = User::where('email', $email)->first();
        if ($user) {
            $user->email_verified_at = now();
            $user->save();
        }

        Cache::forget("verify_code_{$email}");

        // Déterminer la redirection selon le rôle
        $redirect = $user && $user->role === 'entreprise' ? '/entreprise' : '/tableau-de-bord';

        return response()->json(['success' => true, 'redirect' => $redirect]);
    }

    /**
     * Déconnexion
     */
    public function logout()
    {
        LaravelAuth::logout();
        return redirect('/');
    }
}
