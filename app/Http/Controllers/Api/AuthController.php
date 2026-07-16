<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Gate d'accès au back office : vérifie le mot de passe admin
     * et renvoie un token Sanctum à utiliser en Bearer.
     *
     * Le compte admin est créé à la première connexion avec le mot de passe
     * défini dans la config (.env ADMIN_PASSWORD). Ensuite il est modifiable
     * via le profil — la vérification se fait alors sur le hash en base.
     */
    public function login(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string'],
        ]);

        $admin = User::firstOrCreate(
            ['email' => 'admin@rehoboth.local'],
            ['name' => 'Administrateur Rehoboth', 'password' => config('admin.password')]
        );

        if (! Hash::check($request->input('password'), $admin->password)) {
            throw ValidationException::withMessages([
                'password' => ['Mot de passe incorrect'],
            ]);
        }

        // Un seul token actif à la fois.
        $admin->tokens()->delete();
        $token = $admin->createToken('admin')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user'  => ['name' => $admin->name, 'email' => $admin->email],
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()?->currentAccessToken()?->delete();

        return response()->json(['ok' => true]);
    }

    public function me(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'user' => ['name' => $user->name, 'email' => $user->email],
        ]);
    }

    /**
     * Mise à jour du profil admin : nom, e-mail et (optionnellement) mot de passe.
     * Le changement de mot de passe exige le mot de passe actuel.
     */
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'email'            => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'current_password' => ['nullable', 'required_with:password', 'string'],
            'password'         => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (! empty($validated['password'])) {
            if (! Hash::check($request->input('current_password'), $user->password)) {
                throw ValidationException::withMessages([
                    'current_password' => ['Le mot de passe actuel est incorrect'],
                ]);
            }
            $user->password = $validated['password'];
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->save();

        return response()->json([
            'user' => ['name' => $user->name, 'email' => $user->email],
        ]);
    }
}
