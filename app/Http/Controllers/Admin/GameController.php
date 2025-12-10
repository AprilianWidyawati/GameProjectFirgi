<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index()
    {
        $games = Game::all();
        return view('admin.games.index', compact('games'));
    }

    public function create()
    {
        return view('admin.games.create');
    }

    public function store(Request $request)
{
    $data = $request->validate([
        'title' => 'required',
        'developer' => 'required',
        'description' => 'nullable',
        'cover' => 'nullable|image',
        'genres' => 'array',
        'modes' => 'array',
        'platforms' => 'array',
    ]);

    // Simpan JSON
    $data['genres'] = $request->genres ?? [];
    $data['modes'] = $request->modes ?? [];
    $data['platforms'] = $request->platforms ?? [];

    // Upload Cover
    if ($request->hasFile('cover')) {
        $data['cover'] = $request->file('cover')->store('covers', 'public');
    }

    Game::create($data);

    return redirect()->route('games.index')->with('success', 'Game berhasil ditambahkan!');
}


    public function edit($id)
    {
        $game = Game::findOrFail($id);
        return view('admin.games.edit', compact('game'));
    }

    public function update(Request $request, Game $game)
{
    $data = $request->validate([
        'title' => 'required',
        'developer' => 'required',
        'description' => 'nullable',
        'cover' => 'nullable|image',
        'genres' => 'array',
        'modes' => 'array',
        'platforms' => 'array',
    ]);

    $data['genres'] = $request->genres ?? [];
    $data['modes'] = $request->modes ?? [];
    $data['platforms'] = $request->platforms ?? [];

    // Cover baru?
    if ($request->hasFile('cover')) {
        $data['cover'] = $request->file('cover')->store('covers', 'public');
    }

    $game->update($data);

    return redirect()->route('games.index')->with('success', 'Game berhasil diperbarui!');
}


    public function destroy($id)
    {
        Game::destroy($id);
        return redirect()->route('games.index');
    }
}
