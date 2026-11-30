<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class BusinessController extends Controller
{
    public function create()
    {
        $businesses = Business::latest()->get();

        return view('business.create', compact('businesses'));
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'business_name' => 'required|string|max:255',
        'city' => 'nullable|string|max:255',
        'industry' => 'nullable|string|max:255',
        'description' => 'nullable|string',
        'email' => 'nullable|email|max:255',
        'phone' => 'nullable|string|max:30',
        'address' => 'nullable|string|max:500',
        'website_url' => 'nullable|url|max:2048',
        'social_links' => 'nullable|string',
    ]);

    $socialLinks = [];

    if (!empty($validated['social_links'])) {
        $socialLinks = array_filter(
            array_map('trim', explode(',', $validated['social_links']))
        );
    }

    $slug = Str::slug($validated['business_name']);
    $originalSlug = $slug;
    $counter = 1;

    while (Business::where('slug', $slug)->exists()) {
        $slug = $originalSlug . '-' . $counter++;
    }

    unset($validated['social_links']);

    Business::create([
        ...$validated,
        'slug' => $slug,
        'social_links' => $socialLinks,
    ]);

    return redirect()
        ->route('business.create')
        ->with('success', 'Business information saved successfully!');
}

    

public function generate(Business $business, GeminiService $gemini)
{
    try {
        $businessData = $business->only([
    'business_name',
    'city',
    'industry',
    'description',
    'email',
    'phone',
    'address',
    'website_url',
    'social_links',
]);

        // Fetch extracted text from uploaded PDFs
        $businessData['documents'] = $business->documents()
            ->whereNotNull('extracted_text')
            ->where('extracted_text', '!=', '')
            ->limit(5)
            ->pluck('extracted_text')
            ->map(fn ($text) => mb_substr($text, 0, 8000))
            ->values()
            ->all();

        $website = $gemini->generateWebsite($businessData);

        $business->update([
            'website_content' => $website,
            'generation_source' => 'gemini',
        ]);

        return redirect()
            ->route('business.create')
            ->with('success', 'Website generated successfully using Gemini AI!');

    } catch (\Throwable $e) {

        \Illuminate\Support\Facades\Log::error(
            'Website generation used fallback',
            [
                'business_id' => $business->id,
                'error' => $e->getMessage(),
            ]
        );

        $draft = [
            'hero' => [
                'headline' => $business->business_name,
                'subheadline' => $business->description ?? '',
                'button_text' => 'Contact Us',
            ],
            'about' => [
                'title' => 'About ' . $business->business_name,
                'description' => $business->description ?? '',
            ],
            'services' => [],
            'contact' => [
                'email' => $business->email ?? '',
                'phone' => $business->phone ?? '',
                'address' => $business->address ?? '',
            ],
            'footer' => $business->business_name,
            'draft_status' => 'AI generation unavailable - manual review required',
        ];

        $business->update([
            'website_content' => $draft,
            'generation_source' => 'fallback',
        ]);

        return redirect()
            ->route('business.create')
            ->with('error', 'Gemini is temporarily unavailable. A basic fallback draft was saved for manual editing.');
    }
}

public function publish(Business $business)
{
    if (!$business->website_content) {
        return redirect()->back()->with('error', 'Please generate your website first.');
    }

    $business->update([
        'is_published' => true,
        'published_slug' => \Illuminate\Support\Str::slug($business->business_name) . '-' . $business->id,
    ]);

    return redirect()->back()->with('success', 'Website published successfully!');
}

public function edit(Business $business)
{
    if (!$business->website_content) {
        return redirect()->back()
            ->with('error', 'Generate website content first.');
    }

    return view('business.edit', compact('business'));
}

public function updateContent(Request $request, Business $business)
{
    $validated = $request->validate([
        'hero_headline' => 'required|string|max:255',
        'hero_subheadline' => 'nullable|string|max:1000',
        'hero_button_text' => 'nullable|string|max:100',
        'about_title' => 'nullable|string|max:255',
        'about_description' => 'nullable|string|max:2000',
        'contact_email' => 'nullable|email|max:255',
        'contact_phone' => 'nullable|string|max:30',
        'contact_address' => 'nullable|string|max:500',
        'footer' => 'nullable|string|max:500',
    ]);

    $content = $business->website_content;

    $content['hero']['headline'] = $validated['hero_headline'];
    $content['hero']['subheadline'] = $validated['hero_subheadline'] ?? '';
    $content['hero']['button_text'] = $validated['hero_button_text'] ?? '';
    $content['about']['title'] = $validated['about_title'] ?? '';
    $content['about']['description'] = $validated['about_description'] ?? '';
    $content['contact']['email'] = $validated['contact_email'] ?? '';
    $content['contact']['phone'] = $validated['contact_phone'] ?? '';
    $content['contact']['address'] = $validated['contact_address'] ?? '';
    $content['footer'] = $validated['footer'] ?? '';

    $business->update([
        'website_content' => $content
    ]);

    return redirect()->route('website.preview', $business->id)
        ->with('success', 'Website content updated successfully!');
}


public function regenerateSection(
    Request $request,
    Business $business,
    string $section,
    GeminiService $gemini
) {
    $allowedSections = ['hero', 'about', 'services'];

    if (!in_array($section, $allowedSections, true)) {
        abort(404, 'Invalid website section.');
    }

    if (!$business->website_content) {
        return redirect()->back()
            ->with('error', 'Generate website content first.');
    }

    try {
        $regenerated = $gemini->regenerateSection(
            $section,
            $business->only([
                'business_name',
                'city',
                'industry',
                'description',
                'email',
                'phone',
                'address',
                'social_links',
            ])
        );

        // Validate the returned section structure.
        if ($section === 'hero') {
            if (!isset($regenerated['headline'], $regenerated['subheadline'], $regenerated['button_text'])) {
                throw new \RuntimeException('Invalid hero section response.');
            }
        }

        if ($section === 'about') {
            if (!isset($regenerated['title'], $regenerated['description'])) {
                throw new \RuntimeException('Invalid about section response.');
            }
        }

        if ($section === 'services') {
            if (!isset($regenerated[0]) || !is_array($regenerated[0])) {
                throw new \RuntimeException('Invalid services section response.');
            }

            foreach ($regenerated as $service) {
                if (!isset($service['name'], $service['description'])) {
                    throw new \RuntimeException('Invalid service data.');
                }
            }
        }

        // Update only the selected section.
        $content = $business->website_content;
        $content[$section] = $regenerated;

        $business->update([
            'website_content' => $content,
        ]);

        return redirect()
            ->route('website.preview', $business->id)
            ->with('success', ucfirst($section) . ' section regenerated successfully!');

    } catch (\Throwable $e) {

        \Illuminate\Support\Facades\Log::error(
            'Section regeneration controller error',
            [
                'business_id' => $business->id,
                'section' => $section,
                'error' => $e->getMessage(),
            ]
        );

        return redirect()->back()
            ->with('error', 'Unable to regenerate this section. Your existing website content has been preserved.');
    }
}

public function uploadDocument(Request $request, Business $business)
{
    $request->validate([
        'document' => 'required|file|mimes:pdf|max:10240',
    ]);

    $file = $request->file('document');

    $path = $file->store('business-documents', 'local');

    $extractedText = '';

    try {
        $parser = new \Smalot\PdfParser\Parser();

        $pdf = $parser->parseFile(
            storage_path('app/private/' . $path)
        );

        $extractedText = $pdf->getText();

    } catch (\Throwable $e) {
        \Illuminate\Support\Facades\Log::error(
            'PDF text extraction failed',
            ['error' => $e->getMessage()]
        );
    }

    $business->documents()->create([
        'original_name' => $file->getClientOriginalName(),
        'file_path' => $path,
        'file_type' => 'pdf',
        'extracted_text' => $extractedText,
    ]);

    return redirect()->back()->with(
        'success',
        $extractedText
            ? 'PDF uploaded and text extracted successfully!'
            : 'PDF uploaded, but text extraction failed. Please check whether it is a scanned PDF.'
    );
}




}
