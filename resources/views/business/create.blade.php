<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Builds My Website</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fb;
            font-family: Arial, sans-serif;
        }

        .main-card {
            max-width: 1000px;
            margin: 50px auto;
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

        .business-card {
            border: 1px solid #e5e7eb;
            border-radius: 12px;
        }

        .document-item {
            background: #f8f9fc;
            border-radius: 8px;
            padding: 10px;
            margin-top: 8px;
        }

        .source-card {
            background: #f8f9fc;
            border: 1px solid #dee2e6;
            border-radius: 10px;
            padding: 18px;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="main-card">

        <h2 class="brand mb-2">AI Builds My Website</h2>

        <p class="text-muted mb-4">
            Tell us about your business. Our AI will help build your website.
        </p>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                Please check the form fields and try again.
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Business Registration Form -->
        <form action="{{ route('business.store') }}" method="POST">
            @csrf

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Business Name *</label>
                    <input type="text" name="business_name"
                           class="form-control"
                           value="{{ old('business_name') }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">City</label>
                    <input type="text" name="city"
                           class="form-control"
                           value="{{ old('city') }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Industry</label>
                    <input type="text" name="industry"
                           class="form-control"
                           placeholder="Restaurant, Salon, Gym..."
                           value="{{ old('industry') }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Business Email</label>
                    <input type="email" name="email"
                           class="form-control"
                           value="{{ old('email') }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone"
                           class="form-control"
                           value="{{ old('phone') }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Address</label>
                    <input type="text" name="address"
                           class="form-control"
                           value="{{ old('address') }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Business Website URL</label>
                    <input type="url"
                           name="website_url"
                           class="form-control"
                           placeholder="https://example.com"
                           value="{{ old('website_url') }}">
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Business Description</label>
                    <textarea name="description"
                              class="form-control"
                              rows="3">{{ old('description') }}</textarea>
                </div>

                <div class="col-12 mb-4">
                    <label class="form-label">Social Media Links</label>
                    <textarea name="social_links"
                              class="form-control"
                              rows="2"
                              placeholder="Paste links separated by commas">{{ old('social_links') }}</textarea>

                    <small class="text-muted">
                        Instagram, Facebook, LinkedIn, etc.
                    </small>
                </div>

            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100">
                Save Business Information
            </button>
        </form>

        <hr class="my-4">

        <h4 class="mb-3">Your Saved Businesses</h4>

        @forelse($businesses as $business)

            @php
                $sourceUsage = data_get(
                    $business->website_content,
                    '_source_usage',
                    []
                );

                $websiteWasUsed = (bool) data_get(
                    $sourceUsage,
                    'website',
                    false
                );

                $documentsWereUsed = (bool) data_get(
                    $sourceUsage,
                    'documents',
                    false
                );

                $extractedDocuments = $business->documents
                    ->filter(fn($doc) => !empty($doc->extracted_text));
            @endphp

            <div class="card business-card mb-4">
                <div class="card-body">

                    <h5 class="fw-bold">{{ $business->business_name }}</h5>

                    <p class="text-muted mb-3">
                        {{ $business->industry }}
                        @if($business->city)
                            | {{ $business->city }}
                        @endif
                    </p>

                    @if($business->website_url)
                        <p class="small mb-3">
                            Website:
                            <a href="{{ $business->website_url }}"
                               target="_blank"
                               rel="noopener noreferrer">
                                {{ $business->website_url }}
                            </a>
                        </p>
                    @endif

                    <!-- Generate Website -->
                    <form action="{{ route('business.generate', $business->id) }}"
                          method="POST" class="mb-3">
                        @csrf

                        <button type="submit" class="btn btn-success">
                            Generate My Website with AI
                        </button>
                    </form>

                    <!-- PDF Upload -->
                    <div class="border rounded p-3 mb-3">

                        <h6 class="fw-bold mb-2">Upload Business Documents</h6>

                        <form action="{{ route('business.uploadDocument', $business->id) }}"
                              method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="input-group">
                                <input type="file" name="document"
                                       class="form-control" accept=".pdf" required>

                                <button type="submit" class="btn btn-dark">
                                    Upload PDF
                                </button>
                            </div>

                            <small class="text-muted d-block mt-2">
                                Upload brochures, menus or price lists.
                                PDF only, maximum 10 MB.
                            </small>
                        </form>

                        @if($business->documents->count() > 0)
                            <div class="mt-3">
                                <strong>Uploaded Documents</strong>

                                @foreach($business->documents as $document)
                                    <div class="document-item">
                                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                                            <span class="small">
                                                {{ $document->original_name }}
                                            </span>

                                            @if(!empty($document->extracted_text))
                                                <span class="badge bg-success">Text Extracted</span>
                                            @else
                                                <span class="badge bg-warning text-dark">No Text Extracted</span>
                                            @endif

                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                    </div>

                    <!-- Generation Status -->
                    @if($business->website_content)

                        <div class="mb-3">

                            @if($business->generation_source === 'gemini')
                                <span class="badge bg-success">Generated by Gemini AI</span>
                            @elseif($business->generation_source === 'fallback')
                                <span class="badge bg-warning text-dark">
                                    Fallback Draft - Manual Review Required
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    Generation Source Unknown
                                </span>
                            @endif

                        </div>

                        <!-- Sources Used -->
                        @if($business->generation_source === 'gemini')

                            <div class="source-card mb-3">

                                <h6 class="fw-bold mb-3">
                                    Sources Used for Website Generation
                                </h6>

                                <ul class="mb-0">

                                    <li>
                                        Business information
                                        (name, industry, description and contact details)
                                    </li>

                                    @if($websiteWasUsed && $business->website_url)
                                        <li class="mt-2">
                                            Business website:
                                            <a href="{{ $business->website_url }}"
                                               target="_blank"
                                               rel="noopener noreferrer">
                                                {{ $business->website_url }}
                                            </a>
                                            <span class="badge bg-success">Content Extracted</span>
                                        </li>
                                    @elseif($business->website_url)
                                        <li class="mt-2">
                                            Business website was provided but its content
                                            could not be extracted. It was not used for generation.
                                            <span class="badge bg-secondary">Not Used</span>
                                        </li>
                                    @endif

                                    @if($documentsWereUsed && $extractedDocuments->isNotEmpty())

                                        @foreach($extractedDocuments as $document)
                                            <li class="mt-2">
                                                Uploaded PDF:
                                                <strong>{{ $document->original_name }}</strong>
                                                <span class="badge bg-success">Text Extracted</span>
                                            </li>
                                        @endforeach

                                    @else
                                        <li class="mt-2">
                                            No extracted PDF content was used during generation.
                                        </li>
                                    @endif

                                </ul>

                            </div>

                        @endif

                        <!-- Website Actions -->
                        <div class="d-flex flex-wrap gap-2">

                            <a href="{{ route('website.preview', $business->id) }}"
                               class="btn btn-primary btn-sm">
                                Preview Website
                            </a>

                            <a href="{{ route('business.edit', $business->id) }}"
                               class="btn btn-warning btn-sm">
                                Edit Website
                            </a>

                            @if(!$business->is_published)

                                <form action="{{ route('business.publish', $business->id) }}"
                                      method="POST">
                                    @csrf

                                    <button type="submit" class="btn btn-dark btn-sm">
                                        Publish Website
                                    </button>
                                </form>

                            @else

                                <a href="{{ route('website.published', $business->published_slug) }}"
                                   target="_blank"
                                   class="btn btn-success btn-sm">
                                    View Published Website
                                </a>

                            @endif

                        </div>

                        @if($business->is_published)
                            <div class="mt-2">
                                <small class="text-success">Published URL:</small>
                                <a href="{{ route('website.published', $business->published_slug) }}"
                                   target="_blank" class="small">
                                    {{ url('/site/' . $business->published_slug) }}
                                </a>
                            </div>
                        @endif

                    @endif

                </div>
            </div>

        @empty
            <p class="text-muted">No businesses saved yet.</p>
        @endforelse

    </div>
</div>

</body>
</html>
