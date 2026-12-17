@extends('layouts.app')

@section('content')

<div class="container py-5">
    <h1 class="text-center mb-4">Contact Us</h1>

    <div class="row">
        <div class="col-md-5">
            <h3>Get in Touch</h3>
            <p>Have a question? Send us a message.</p>
            <p>📍 Coimbatore, Tamil Nadu</p>
            <p>📧 foodiehub@example.com</p>
            <p>📞 9876543210</p>
        </div>

        <div class="col-md-7">
            <form onsubmit="event.preventDefault(); alert('Thank you! Your message has been received.'); this.reset();">
                <input type="text" class="form-control mb-3" placeholder="Your Name" required>
                <input type="email" class="form-control mb-3" placeholder="Your Email" required>
                <input type="text" class="form-control mb-3" placeholder="Subject" required>
                <textarea class="form-control mb-3" rows="5" placeholder="Your Message" required></textarea>
                <button class="btn btn-warning">Send Message</button>
            </form>
        </div>
    </div>
</div>

@endsection