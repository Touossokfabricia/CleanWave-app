<?php
// app/Http/Controllers/Auth/RegisterController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    public function register(Request $request)
    {


         try { 
        // Validation des données
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        // Déterminer le type d'utilisateur
        // Si le champ type n'est pas fourni, c'est un citoyen
        // Si le champ type est fourni, c'est un admin qui crée le compte
        $type = $request->has('type') ? $request->type : 'citoyen';

        // Création de l'utilisateur
        $user = User::create([
            'nom' => $request->nom,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'type' => $type,
        ]);

        // Réponse de succès
       $response = response()->json([
    'message' => 'Utilisateur créé avec succès',
    'user' => $user,
    'user_type' => $type
], 201);

return $response->withHeaders([
    'Access-Control-Allow-Origin' => 'http://localhost:3000',
    'Access-Control-Allow-Methods' => 'GET, POST, PUT, DELETE, OPTIONS',
    'Access-Control-Allow-Headers' => 'Content-Type, Authorization',
]);

         }
         catch (\Exception $e) {
               \Log::error('Registration error: ' . $e->getMessage());
        return response()->json([
            'message' => 'Erreur serveur lors de l\'inscription',
            'error' => $e->getMessage()
        ], 500); 
         }
    }
}