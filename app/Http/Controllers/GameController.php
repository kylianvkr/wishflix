<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\Category;
use App\Models\Platform;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use App\Http\Requests\StoreGameRequest;
use App\Http\Requests\UpdateGameRequest;

class GameController extends Controller
{
    public function index(Request $request)
    {
        $featured = Game::where('featured', true)->inRandomOrder()->first();
        $topRated = Game::orderByDesc('rating')->limit(6)->with('category')->get();
        
        $games = Game::query()
            ->when($request->query('category'), fn ($query, $id) =>
                $query->where('category_id', $id))
            ->with('category')  
            ->paginate(9)
            ->withQueryString();

        return view('home', [
            'games' => $games,
            'featured' => $featured, 
            'topRated' => $topRated, 
            'categories' => Category::withCount('games')->get()
            ]);
    }

    public function wishlist()
    {
        return view('wishlist');
    }

    public function login()
    {
        return view('login');
    }

    public function show(int $id)
    {
        return view('game-detail', ['game' => Game::findOrFail($id)]);
    }

    public function create()
    {
        return view('game.create', ['categories' => Category::all(), 'platforms' => Platform::all()]);
    }

    public function store(StoreGameRequest $request)
    {
        $validated = $request->validated();
        $game = Game::create(Arr::except($validated, 'platform_ids'));
        $game->platforms()->sync($validated['platform_ids'] ?? []);
        
        return redirect()->route('game.show', $game)->with('success', 'Jeu créé !');
    }

    public function edit(Game $game)
    {
        return view('game.edit', [
            'game' => $game,
            'categories' => Category::all(),
            'platforms' => Platform::all(),
        ]);
    }

    public function update(UpdateGameRequest $request, Game $game)
    {
        $validated = $request->validated();
        $game->update(Arr::except($validated, 'platform_ids'));
        $game->platforms()->sync($validated['platform_ids'] ?? []);
        return redirect()->route('game.show', $game)->with('success', 'Jeu mise à jour !');
    }

    public function destroy(Game $game)
    {
        $game->platforms()->detach();
        $game->delete();

        return redirect()->route('home')->with('success', 'Jeu supprimée !');
    }
}
