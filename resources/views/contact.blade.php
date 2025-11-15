@extends('layouts.app')

@section('title', 'Contact')

@section('content')
<div class="container-card">
    <h2 class="mb-3 text-center fw-bold text-brown">Contact Us</h2>
    <p class="text-center text-muted mb-4">
        Have questions or feedback? We’d love to hear from you!
    </p>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <form>
                <div class="mb-3">
                    <label for="name" class="form-label fw-bold text-brown">Name</label>
                    <input type="text" class="form-control input-cozy" id="name" placeholder="Enter your name">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label fw-bold text-brown">Email</label>
                    <input type="email" class="form-control input-cozy" id="email" placeholder="Enter your email">
                </div>
                <div class="mb-3">
                    <label for="message" class="form-label fw-bold text-brown">Message</label>
                    <textarea class="form-control input-cozy" id="message" rows="4" placeholder="Write your message here..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100 shadow-sm">Send Message</button>
            </form>

            <div class="text-center mt-5">
                <p class="text-muted mb-1">Or reach me directly:</p>
                <p class="fw-bold text-brown mb-0">michaeljohn.alarde@eme.com</p>
                <p class="fw-bold text-brown">+63 912 345 6789</p>
            </div>
        </div>
    </div>
</div>

{{-- Local page styling --}}
<style>
    .text-brown {
        color: #4B3F2F;
    }

    .input-cozy {
        background-color: #FFFDF9;
        border: 1px solid #D8CBB8;
        border-radius: 8px;
        transition: all 0.2s ease-in-out;
    }

    .input-cozy:focus {
        border-color: #A97155;
        box-shadow: 0 0 6px rgba(169, 113, 85, 0.4);
    }

    .container-card {
        transition: all 0.3s ease;
    }

    .container-card:hover {
        box-shadow: 0 6px 16px rgba(139, 94, 60, 0.2);
    }
</style>
@endsection
