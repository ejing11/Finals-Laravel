<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    public function home()
    {
        // Get latest 3 recipes (or fewer if not enough)
        $latestRecipes = \App\Models\Recipe::latest()->take(3)->get();

        return view('home', compact('latestRecipes'));
    }

    public function index()
    {
        $recipes = Recipe::whereNull('deleted_at')->get();
        return view('recipes.index', compact('recipes'));
    }

    public function create()
    {
        return view('recipes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'ingredients' => 'required',
            'instructions' => 'required',
        ]);

        Recipe::create($request->all());

        return redirect()->route('recipes.index')->with('success', 'Recipe added successfully!');
    }

    public function show(Recipe $recipe)
    {
        return view('recipes.show', compact('recipe'));
    }

    public function edit(Recipe $recipe)
    {
        return view('recipes.edit', compact('recipe'));
    }

    public function update(Request $request, Recipe $recipe)
    {
        $request->validate([
            'title' => 'required',
            'ingredients' => 'required',
            'instructions' => 'required',
        ]);

        $recipe->update($request->all());

        return redirect()->route('recipes.index')->with('success', 'Recipe updated!');
    }

    public function destroy(Recipe $recipe)
    {
        $id = $recipe->id;
        $recipe->delete();

        return redirect()
            ->route('recipes.index')
            ->with('success', 'Recipe deleted.')
            ->with('undo_recipe_id', $id);
    }

    public function restore($id)
    {
        $recipe = \App\Models\Recipe::withTrashed()->findOrFail($id);
        $recipe->restore();

        return redirect()->route('recipes.index')->with('success', 'Recipe restored successfully!');
    }
}
