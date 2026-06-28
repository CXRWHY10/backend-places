<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    public function register(Request $request)
    {
        
        $request->validate([
            'nombres' => 'required|string',
            'primer_apellido' => 'required|string',
            'ci' => 'required|string|unique:users',
            'fecha_nacimiento' => 'required|date',
            'genero' => 'required|string',
            'celular' => 'required|integer',
            'email' => 'required|email|unique:users',
            'usuario' => 'required|string|unique:users',
            'password' => 'required|string|min:6',
        ]);

        
        $user = User::create([
            'nombres' => $request->nombres,
            'primer_apellido' => $request->primer_apellido,
            'segundo_apellido' => $request->segundo_apellido,
            'ci' => $request->ci,
            'complemento' => $request->complemento,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'genero' => $request->genero,
            'direccion' => $request->direccion,
            'telefono' => $request->telefono,
            'celular' => $request->celular,
            'email' => $request->email,
            'usuario' => $request->usuario,
            'password' => Hash::make($request->password), 
            'rol' => 'usuario',
        ]);


        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'mensaje' => 'Usuario creado exitosamente',
            'token' => $token,
            'usuario' => $user
        ]);
    }

  
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

       
        $user = User::where('email', $request->email)->first();

        
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'mensaje' => 'Las credenciales son incorrectas'
            ], 401); 
        }

        
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'mensaje' => 'Login exitoso',
            'token' => $token,
            'usuario' => $user
        ]);
    }
}