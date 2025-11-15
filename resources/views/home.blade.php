@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="hero-section text-center">
    <div class="overlay"></div>
    <div class="hero-content">
        <h1 class="display-2 fw-bold text-dark">Welcome to Recipe Manager 🍲</h1>
        <p class="lead text-dark mb-4">
            Organize, create, and discover your favorite recipes with ease.
        </p>
        <a href="{{ route('recipes.index') }}" class="btn btn-light btn-lg shadow">
            View All Recipes
        </a>
    </div>
</div>

{{-- Undo Message --}}
@if(session('success'))
<div class="alert alert-success text-center mt-3">
    {{ session('success') }}
    @if(session('undo_recipe_id'))
        <form method="POST" action="{{ route('recipes.restore', session('undo_recipe_id')) }}" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-warning btn-sm ms-3">Undo Delete</button>
        </form>
    @endif
</div>
@endif

{{-- Latest Recipes Preview --}}
<div class="container my-5">
    <h2 class="text-center mb-4 fw-bold">Latest Recipes</h2>
    <div class="row justify-content-center">
        @forelse($latestRecipes as $recipe)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">{{ $recipe->title }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($recipe->instructions, 80) }}</p>
                        <a href="{{ route('recipes.show', $recipe->id) }}" class="btn btn-primary btn-sm">View Recipe</a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center text-muted">No recipes yet. Start adding some delicious meals!</p>
        @endforelse
    </div>
</div>
@endsection

@push('styles')
<style>
.hero-section {
    position: relative;
    background: url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1400&q=80') center/cover no-repeat;
    height: 85vh;
    display: flex;
    align-items: center;
    justify-content: center;
}
.hero-section .overlay {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background-color: rgba(0, 0, 0, 0.45);
    z-index: 1;
}
.hero-content { position: relative; z-index: 2; }
.hero-content h1, .hero-content p {
    text-shadow: 1px 2px 5px rgba(0,0,0,0.5);
}
</style>
@endpush
