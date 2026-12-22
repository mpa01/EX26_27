<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Resources\UserResource;
use App\Http\Requests\UpdateUserRequest;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $users = User::with('role')->get();

        return UserResource::collection($users)
            ->additional(['meta' => 'Usuaris mostrats correctament']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        // Si no existeix, el binding ja retorna 404
        $user->load('categories', 'role'); //, 'incidents');  // CORRECCIÓ: eliminado este join puesto que con 'categories' ya tienes los datos de la relacion M:N

        return (new UserResource($user))
            ->additional(['meta' => 'Usuari mostrat correctament']);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        // $user ja ve filtrat per ID o email gràcies al Route::bind('user') de AppServiceProvider.
        // validated() només conté els camps enviats i vàlids (regles 'sometimes' del Request).
        $user->update($request->userData());

        return (new UserResource($user->load('role')))
            ->additional(['meta' => 'Usuari actualitzat correctament']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * Baixa lògica: no s'esborra el registre, es marca status = 'n'.
     */
    public function destroy(User $user)
    {
        if ($user->status === 'n') {
            return response()->json(['message' => 'L\'usuari ja estava donat de baixa'], 409);
        }

        $user->status = 'n';
        $user->save();

        return (new UserResource($user->load('role')))
            ->additional(['meta' => 'Usuari donat de baixa correctament (status = n)']);
    }

    public function showByEmail(string $email)
    {
        $user = User::where('email', $email)->firstOrFail();
        $user->load('categories', 'role'); //, 'incidents');

        return (new UserResource($user))
            ->additional(['meta' => 'Usuari mostrat correctament']);
    }
}


