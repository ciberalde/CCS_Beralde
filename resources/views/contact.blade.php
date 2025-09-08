@extends('layouts.app')

@section('title', 'Contact')

@section('content')
    <div class="text-center my-5">
        <h1 style="color: #FFD700; text-shadow: 2px 2px 8px #333;">Contact Us</h1>
        <p style="color: #eee; text-shadow: 1px 1px 4px #111;">If you have any questions, please fill out the form below and we will get back to you shortly.</p>
    </div>
    
    <form action=" " method="POST" class="bg-white p-4 shadow rounded mx-auto" style="max-width: 500px;">
        <div class="mb-3">
            <label class="form-label">Name:</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email:</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Message:</label>
            <textarea name="message" rows="4" class="form-control" required></textarea>
        </div>

        <button type="submit" class="btn btn-primary w-100">Send</button>
    </form>

    <div class="text-center mt-5" style="color: #eee; text-shadow: 1px 1px 4px #111;">
        <p>You can also reach us directly at:</p>
        <ul class="list-unstyled">
            <li>Phone: (012) 345-6789</li>
            <li>Email: ccs@cspc.edu.ph</li>
            <li>Address: Camarines Sur Polytechnic Colleges, Nabua, Camarines Sur</li>
        </ul>
    </div>
@endsection

@section('script')

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            console.log("Contact Page Loaded");

            const form = document.querySelector("form");
            form.addEventListener("submit", function(e) {
                e.preventDefault();
                alert("Form submitted successfully!");
            });
        });
    </script>
@endsection