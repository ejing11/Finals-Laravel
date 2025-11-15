@extends('layouts.app')

@section('title', $recipe->title)

@section('content')
<div class="container-card p-4">
    <h2 class="text-center text-brown fw-bold mb-4">{{ $recipe->title }}</h2>

    <div class="row g-4">
        {{-- Ingredients Section --}}
        <div class="col-12 col-md-6">
            <div class="p-3 border rounded bg-cream shadow-sm h-100">
                <h5 class="text-brown fw-semibold mb-2">🧂 Ingredients</h5>
                <div class="text-secondary">{!! nl2br(e($recipe->ingredients)) !!}</div>
            </div>
        </div>

        {{-- Instructions Section --}}
        <div class="col-12 col-md-6">
            <div class="p-3 border rounded bg-cream shadow-sm h-100">
                <h5 class="text-brown fw-semibold mb-2">🍳 Instructions</h5>
                <div class="text-secondary">{!! nl2br(e($recipe->instructions)) !!}</div>
            </div>
        </div>
    </div>

    <div class="mt-4 text-end">
        <a href="{{ route('recipes.index') }}" class="btn btn-brown shadow-sm">⬅ Back to Recipes</a>
    </div>
</div>

{{-- Custom Styling --}}
<style>
    .container-card {
        background-color: #FFF8F0;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .text-brown {
        color: #4B3F2F;
    }

    .bg-cream {
        background-color: #FFF1E0;
    }

    .btn-brown {
        background-color: #8B5E3C;
        color: #fff;
        border: none;
        transition: 0.3s ease;
    }

    .btn-brown:hover {
        background-color: #A97450;
        color: #fff;
    }

    h5 {
        border-bottom: 2px solid #E0C3A0;
        padding-bottom: 5px;
    }
</style>
@endsection
