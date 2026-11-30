<?php

namespace App\Http\Controllers;

use App\Models\Business;

class WebsiteController extends Controller
{
    public function preview(Business $business)
    {
        if (!$business->website_content) {
            return redirect()->route('business.create')
                ->with('error', 'Generate website content first.');
        }

        $isPublished = false;

        return view('website.preview', compact('business', 'isPublished'));
    }

    public function published($slug)
    {
        $business = Business::where('published_slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $isPublished = true;

        return view('website.preview', compact('business', 'isPublished'));
    }
}
