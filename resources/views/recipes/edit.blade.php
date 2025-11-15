@extends('layouts.app')

@section('title', 'Edit Recipe')

@section('content')
<div class="container-card p-4">
    <h2 class="mb-4 text-center text-brown fw-bold">✏️ Edit Recipe</h2>

    <form action="{{ route('recipes.update', $recipe) }}" method="POST" class="mx-auto" style="max-width: 700px;">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold text-brown">Title</label>
            <input type="text" name="title" value="{{ $recipe->title }}" class="form-control border-cream shadow-sm" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold text-brown">Ingredients</label>
            <textarea name="ingredients" class="form-control border-cream shadow-sm" rows="3" required>{{ $recipe->ingredients }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold text-brown">Instructions</label>
            <textarea name="instructions" class="form-control border-cream shadow-sm" rows="4" required>{{ $recipe->instructions }}</textarea>
        </div>

        <div class="text-center mt-4">
            <button class="btn btn-brown shadow-sm me-2">Update</button>
            <a href="{{ route('recipes.index') }}" class="btn btn-secondary shadow-sm">⬅ Back</a>
        </div>
    </form>
</div>

{{-- Custom Page Styling --}}
<style>
    .container-card {
        background-color: #FFF8F0;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .text-brown {
        color: #4B3F2F;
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

    .border-cream {
        border: 1px solid #E0C3A0 !important;
    }

    .form-control:focus {
        border-color: #C58B55;
        box-shadow: 0 0 5px rgba(197, 139, 85, 0.4);
    }
</style>
@endsection
