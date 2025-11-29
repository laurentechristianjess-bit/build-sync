@extends('layout.home')
@section('scripts')
@section('styles')

    <body class="home-body">

        <div>
            @include('layout.sidebar')
        </div>
        <div class="hero">
            <h1>Welcome to BuildSync</h1>
            <p>Your trusted partner in hardware and construction supplies.</p>
        </div>

        <div class="trust-section">
            <h2>Why Our Clients Trust Us</h2>
            <div class="trust-icons mb-4">
                <i class="bi bi-shield-check"></i>
                <i class="bi bi-truck"></i>
                <i class="bi bi-hand-thumbs-up"></i>
                <i class="bi bi-people"></i>
            </div>
            <p style="max-width:700px; margin:0 auto;">
                BuildSync provides top-quality materials with fair pricing, reliable service, and fast delivery.
                We value long-term partnerships and treat every client like family.
            </p>
        </div>

        <div class="container my-5">
            <h2 class="text-center mb-4" style="color:#3a2f1f;">What Our Clients Say</h2>

            <div class="testimonial">
                <p>"BuildSync never fails to deliver on time. Their products are durable and their staff are friendly!"</p>
                <small>— Engr. Santos, Construction Manager</small>
            </div>

            <div class="testimonial">
                <p>"We've been ordering from BuildSync for years. Excellent service and great pricing!"</p>
                <small>— Ms. Cruz, Hardware Owner</small>
            </div>
        </div>

        <footer>
            <p>&copy; {{ date('Y') }} BuildSync | Trusted by Builders Nationwide</p>
        </footer>
    </body>
