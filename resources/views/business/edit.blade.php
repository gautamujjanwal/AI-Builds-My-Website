
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Website - {{ $business->business_name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fb;
            font-family: Arial, sans-serif;
        }
        .editor-card {
            max-width: 850px;
            margin: 40px auto;
            padding: 35px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 5px 25px rgba(0,0,0,.07);
        }
        .brand {
            color: #6558e8;
            font-weight: 700;
        }
        .form-label {
            font-weight: 600;
        }
        .section-title {
            color: #6558e8;
            font-weight: 700;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="editor-card">

        <h2 class="brand">Edit Your Website</h2>
        <p class="text-muted">
            Update the content of {{ $business->business_name }}.
        </p>

        @if($errors->any())
            <div class="alert alert-danger">
                Please correct the following errors:
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php
            $content = $business->website_content;
        @endphp

        <form action="{{ route('business.updateContent', $business->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <h5 class="section-title mt-3 mb-3">Hero Section</h5>

            <div class="mb-3">
                <label class="form-label">Main Headline</label>
                <input type="text" name="hero_headline"
                       class="form-control"
                       value="{{ old('hero_headline', data_get($content, 'hero.headline')) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Subheadline</label>
                <textarea name="hero_subheadline" class="form-control"
                          rows="3">{{ old('hero_subheadline', data_get($content, 'hero.subheadline')) }}</textarea>
            </div>

            <div class="mb-4">
                <label class="form-label">Button Text</label>
                <input type="text" name="hero_button_text"
                       class="form-control"
                       value="{{ old('hero_button_text', data_get($content, 'hero.button_text')) }}">
            </div>

            <hr>

            <h5 class="section-title mt-4 mb-3">About Section</h5>

            <div class="mb-3">
                <label class="form-label">About Title</label>
                <input type="text" name="about_title"
                       class="form-control"
                       value="{{ old('about_title', data_get($content, 'about.title')) }}">
            </div>

            <div class="mb-4">
                <label class="form-label">About Description</label>
                <textarea name="about_description" class="form-control"
                          rows="4">{{ old('about_description', data_get($content, 'about.description')) }}</textarea>
            </div>

            <hr>

            <h5 class="section-title mt-4 mb-3">Contact Section</h5>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="contact_email"
                       class="form-control"
                       value="{{ old('contact_email', data_get($content, 'contact.email')) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" name="contact_phone"
                       class="form-control"
                       value="{{ old('contact_phone', data_get($content, 'contact.phone')) }}">
            </div>

            <div class="mb-4">
                <label class="form-label">Address</label>
                <input type="text" name="contact_address"
                       class="form-control"
                       value="{{ old('contact_address', data_get($content, 'contact.address')) }}">
            </div>

            <hr>

            <h5 class="section-title mt-4 mb-3">Footer</h5>

            <div class="mb-4">
                <label class="form-label">Footer Text</label>
                <input type="text" name="footer"
                       class="form-control"
                       value="{{ old('footer', data_get($content, 'footer')) }}">
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-success">
                    Save Changes
                </button>

                <a href="{{ route('website.preview', $business->id) }}"
                   class="btn btn-primary">
                    Back to Preview
                </a>

                <a href="{{ route('business.create') }}"
                   class="btn btn-outline-secondary">
                    Dashboard
                </a>
            </div>

        </form>

    </div>
</div>

</body>
</html>
