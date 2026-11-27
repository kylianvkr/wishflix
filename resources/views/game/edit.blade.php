@extends('layouts.app')

@section('title', 'Modifier le jeu')

@section('content')
    <form method="POST" action="{{ route('game.update', $game) }}">
        @csrf
        @method('PUT')
        <label for="title">Titre</label>
        <input id="title" name="title" type="text" value="{{ old('title', $game->title) }}">
        @error('title')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="synopsis">Synopsis</label>
        <textarea id="synopsis" name="synopsis">{{ old('synopsis', $game->synopsis) }}</textarea>
        @error('synopsis')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="release_year">Année de sortie</label>
        <input id="release_year" name="release_year" type="number" value="{{ old('release_year', $game->release_year) }}">
        @error('release_year')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="rating">Note</label>
        <input id="rating" name="rating" type="number" step="0.1" value="{{ old('rating', $game->rating) }}">
        @error('rating')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="playtime_hours">Durée de vie</label>
        <input id="playtime_hours" name="playtime_hours" type="number" value="{{ old('playtime_hours', $game->playtime_hours) }}">
        @error('playtime_hours')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="cover_url">Url de cover</label>
        <input id="cover_url" name="cover_url" type="text" value="{{ old('cover_url', $game->cover_url) }}">
        @error('cover_url')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="status">status</label>
        <select id="status" name="status">
            <option value="released" @selected(old('status', $game->status) === 'released')>Disponible</option>
            <option value="upcoming" @selected(old('status', $game->status) === 'upcoming')>Upcoming</option>
            <option value="early_access" @selected(old('status', $game->status) === 'early_access')>Early Access</option>
        </select>
        @error('status')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="category_id">Catégorie</label>
        <select id="category_id" name="category_id">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((int) old('category_id', $game->category_id) === $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id')
            <p class="error">{{ $message }}</p>
        @enderror

        <fieldset>
            <legend>Plateformes</legend>
            @foreach ($platforms as $platform)
                <label>
                    <input type="checkbox" name="platform_ids[]" value="{{ $platform->id }}" @checked(in_array($platform->id, old('platform_ids', $game->platforms->pluck('id')->all())))>
                    {{ $platform->name }}
                </label>
            @endforeach
            @error('platform_ids.*')
                <p class="error">{{ $message }}</p>
            @enderror
        </fieldset>

        <label>
            <input type="hidden" name="featured" value="0" />
            <input type="checkbox" name="featured" value="1" @checked(old('featured', $game->featured))>
            Jeu à la une
        </label>
        @error('featured')
                <p class="error">{{ $message }}</p>
        @enderror
        <br>
        <button type="submit">Modifier le jeu</button>
    </form>
@endsection
