@extends('layouts.app')

@section('title', 'All Recipes')

@section('content')
<div class="container-card p-4">
    <h1 class="mb-4 text-center text-brown fw-bold">All Recipes</h1>

    {{-- Success message --}}
    @if (session('success'))
        <div class="alert alert-success text-center shadow-sm rounded">{{ session('success') }}</div>
    @endif

    {{-- Top Buttons (Undo + Add Recipe beside each other) --}}
    <div class="d-flex justify-content-end align-items-center mb-3 gap-2">
        @if(session('undo_recipe_id'))
            <form method="POST" action="{{ route('recipes.restore', session('undo_recipe_id')) }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-warning fw-semibold shadow-sm">
                    Undo Delete
                </button>
            </form>
        @endif

        <a href="{{ route('recipes.create') }}" class="btn btn-brown shadow-sm">
            Add Recipe
        </a>
    </div>

    {{-- Recipes Table --}}
    <div class="table-responsive">
        <table class="table table-hover align-middle text-center shadow-sm">
            <thead class="table-warning text-brown">
                <tr>
                    <th>Title</th>
                    <th width="220px">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($recipes as $recipe)
                <tr class="bg-light">
                    <td class="fw-semibold">{{ $recipe->title }}</td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('recipes.show', $recipe) }}" class="btn btn-info btn-sm shadow-sm">View</a>
                            <a href="{{ route('recipes.edit', $recipe) }}" class="btn btn-warning btn-sm shadow-sm">Edit</a>
                            <form action="{{ route('recipes.destroy', $recipe) }}" method="POST" class="m-0">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm shadow-sm" onclick="return confirm('Delete this recipe?')">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="2" class="text-center text-muted py-4">No recipes yet. Add one!</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Custom styles --}}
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
        background-color: #804112;
        color: white;
        border: none;
        transition: 0.3s ease;
    }

    .btn-brown:hover {
        background-color: #A97450;
        color: #fff;
    }

    .table thead th {
        background-color: #FFD580 !important;
    }

    .table tbody tr:hover {
        background-color: #FFF1E0;
        transition: background-color 0.3s ease;
    }

    .btn-outline-warning {
        border-color: #FFD580;
        color: #8B5E3C;
    }

    .btn-outline-warning:hover {
        background-color: #FFD580;
        color: #4B3F2F;
    }
</style>
@endsection
