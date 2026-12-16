<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Models\User;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     * category (category, user, category_user)
     */
    public function index()
    {
        $categories = Category::with('users.role')->get();

        return CategoryResource::collection($categories)
            ->additional(['meta' => 'Categories mostrades correctament']);
    }

    /**
     * Store a newly created resource in storage.
     * Carrega la 'category' amb els 'users' a 'category_user'.
     */
    public function store(StoreCategoryRequest $request)
    {
        $category = Category::firstOrCreate(['name' => $request->category]);
        $user = User::where('email', $request->email)->firstOrFail();

        $category->users()->attach($user->id, [
            'description' => $request->description,
            'priority' => $request->priority,
            'status' => 'pending',
        ]);

        return (new CategoryResource($category->load('users.role')))
            ->additional(['meta' => 'Incidència creada correctament'])
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     * Cerca per 'ID' (ruta separada: /category/{id}).
     */
    public function show(int $id)
    {
        $category = Category::with('users.role')->findOrFail($id);

        return (new CategoryResource($category))
            ->additional(['meta' => 'Categoria mostrada correctament']);
    }

    /**
     * Cerca per 'category.name' (ruta separada: /category/{name}).
     * Accepta el nom sencer o el principi: /category/Hardwa → Hardware.
     */
    public function showByName(string $name)
    {
        $category = Category::with('users.role')
            ->where('name', 'like', $name . '%')
            ->firstOrFail();

        return (new CategoryResource($category))
            ->additional(['meta' => 'Categoria mostrada correctament']);
    }
}
