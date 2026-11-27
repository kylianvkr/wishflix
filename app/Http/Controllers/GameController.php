<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\Category;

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
}
