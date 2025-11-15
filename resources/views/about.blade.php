@extends('layouts.app')

@section('title', 'About')

@section('content')
<div class="container-card text-center py-4">
    <h2 class="mb-3 fw-bold text-brown">About Recipe Manager</h2>
    <p class="text-muted mb-4">
        A simple web application built using <strong>Laravel</strong> to manage, create, and store your favorite recipes.
    </p>

    <div class="mb-4">
        <img src="https://cdn-icons-png.flaticon.com/512/3075/3075977.png" alt="Chef Hat" width="100" style="background-color:#FFF8F0;">
    </div>

    <p class="text-brown">
        This project was developed by <strong>MJ Alarde</strong> as a
        <em>Pre-Capstone Project</em> for practicing Laravel CRUD, routes, and Blade templates.
    </p>

    <div class="mt-4">
        <p class="fw-bold text-brown mb-1">Technologies Used:</p>
        <p class="text-muted">
            Laravel 10 • PHP • MySQL • Bootstrap 5
        </p>
    </div>

    <p class="mt-4 fst-italic text-secondary">
        🍳 “Cooking is an art — and so is coding.”
    </p>
</div>

{{-- Local style to match cozy palette --}}
<style>
    .text-brown {
        color: #4B3F2F;
    }

    .container-card {
        background: #FFFAF4;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .container-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(139, 94, 60, 0.15);
    }
</style>
@endsection
