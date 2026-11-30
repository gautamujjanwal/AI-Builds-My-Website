<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $business->business_name }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            color: #25243a;
            background: #f8f9fc;
        }

        .top-bar {
            background: #29245c;
            color: white;
            padding: 12px 25px;
        }

        .hero {
            background: linear-gradient(135deg, #29245c, #6558e8);
            color: white;
            padding: 100px 20px;
            text-align: center;
        }

        .hero h1 {
            font-size: clamp(32px, 5vw, 52px);
            font-weight: 700;
        }

        .section {
            padding: 65px 20px;
        }

        .service-card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            height: 100%;
            box-shadow: 0 4px 18px rgba(0,0,0,.05);
        }

        .service-card h4 {
            color: #6558e8;
        }

        .contact-section {
            background: #f0efff;
        }

        footer {
            background: #29245c;
            color: white;
            padding: 25px;
            text-align: center;
        }

        .dashboard-link {
            color: white;
            text-decoration: none;
        }

        .regenerate-area {
            text-align: center;
            margin-top: 25px;
        }
    </style>
</head>

<body>

@php
    $content = $business->website_content ?? [];

    $hero = $content['hero'] ?? [];
    $about = $content['about'] ?? [];
    $services = $content['services'] ?? [];
    $contact = $content['contact'] ?? [];

    $isPublished = $isPublished ?? false;
@endphp

<!-- Preview Toolbar: Only visible in preview mode -->
@if(!$isPublished)
    <div class="top-bar d-flex justify-content-between align-items-center">
        <span>Website Preview</span>

        <a href="{{ route('business.create') }}" class="dashboard-link">
            ← Back to Dashboard
        </a>
    </div>
@endif

@if(!$isPublished && session('success'))
    <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(!$isPublished && session('error'))
    <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Navigation -->
<nav class="navbar navbar-light bg-white px-4 py-3">
    <div class="container">

        <a class="navbar-brand fw-bold" href="#">
            {{ $business->business_name }}
        </a>

        <a href="#contact" class="btn btn-primary">
            Contact Us
        </a>

    </div>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div class="container">

        <h1>{{ $hero['headline'] ?? $business->business_name }}</h1>

        <p class="lead mt-3">
            {{ $hero['subheadline'] ?? $business->description ?? '' }}
        </p>

        <a href="#contact" class="btn btn-light btn-lg mt-3">
            {{ $hero['button_text'] ?? 'Contact Us' }}
        </a>

        @if(!$isPublished)
            <div class="regenerate-area">
                <form action="{{ route('business.regenerateSection', [$business->id, 'hero']) }}"
                      method="POST">
                    @csrf

                    <button type="submit" class="btn btn-outline-light btn-sm">
                        Regenerate Hero with AI
                    </button>
                </form>
            </div>
        @endif

    </div>
</section>

<!-- About Section -->
<section class="section">
    <div class="container">

        <h2 class="text-center mb-4">
            {{ $about['title'] ?? 'About Us' }}
        </h2>

        <p class="text-center text-muted mx-auto"
           style="max-width:750px">
            {{ $about['description'] ?? $business->description ?? '' }}
        </p>

        @if(!$isPublished)
            <div class="regenerate-area">
                <form action="{{ route('business.regenerateSection', [$business->id, 'about']) }}"
                      method="POST">
                    @csrf

                    <button type="submit" class="btn btn-outline-primary btn-sm">
                        Regenerate About with AI
                    </button>
                </form>
            </div>
        @endif

    </div>
</section>

<!-- Services Section -->
<section class="section bg-light">
    <div class="container">

        <h2 class="text-center mb-5">Our Services</h2>

        <div class="row g-4">

            @forelse($services as $service)

                <div class="col-md-4">
                    <div class="service-card">

                        <h4>{{ $service['name'] ?? '' }}</h4>

                        <p class="text-muted">
                            {{ $service['description'] ?? '' }}
                        </p>

                    </div>
                </div>

            @empty

                <p class="text-center text-muted">
                    No services have been added yet.
                </p>

            @endforelse

        </div>

        @if(!$isPublished)
            <div class="regenerate-area">
                <form action="{{ route('business.regenerateSection', [$business->id, 'services']) }}"
                      method="POST">
                    @csrf

                    <button type="submit" class="btn btn-outline-primary btn-sm">
                        Regenerate Services with AI
                    </button>
                </form>
            </div>
        @endif

    </div>
</section>

<!-- Contact Section -->
<section class="section contact-section" id="contact">

    <div class="container text-center">

        <h2 class="mb-4">Get In Touch</h2>

        @if(!empty($contact['email']))
            <p>
                <strong>Email:</strong>
                <a href="mailto:{{ $contact['email'] }}">
                    {{ $contact['email'] }}
                </a>
            </p>
        @endif

        @if(!empty($contact['phone']))
            <p>
                <strong>Phone:</strong>
                <a href="tel:{{ $contact['phone'] }}">
                    {{ $contact['phone'] }}
                </a>
            </p>
        @endif

        @if(!empty($contact['address']))
            <p>
                <strong>Address:</strong>
                {{ $contact['address'] }}
            </p>
        @endif

        @if(!empty($business->city))
            <p>
                <strong>City:</strong>
                {{ $business->city }}
            </p>
        @endif

    </div>

</section>

<!-- Footer -->
<footer>
    <p class="mb-0">
        {{ $content['footer'] ?? $business->business_name }}
    </p>

    <small>
        Website created with AI Builds My Website
    </small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
