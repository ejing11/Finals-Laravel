@extends('layouts.app')

@section('title', 'Add Recipe')

@section('content')
<div class="container-card">
    <h2 class="mb-4 text-center">Add New Recipe</h2>
    <form action="{{ route('recipes.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Ingredients</label>
            <textarea name="ingredients" class="form-control" rows="3" required></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Instructions</label>
            <textarea name="instructions" class="form-control" rows="4" required></textarea>
        </div>
        <div class="text-center">
            <button class="btn btn-success">Save</button>
            <a href="{{ route('recipes.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </form>
</div>
@endsection
