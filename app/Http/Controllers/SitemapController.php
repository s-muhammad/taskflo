<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * نقشه سایت داینامیک (صفحه لندینگ + مقالات وبلاگ)
     */
    public function index(): Response
    {
        $blogs = Blog::query()
            ->select(['id', 'slug', 'updated_at'])
            ->whereNotNull('slug')
            ->where('slug', '!=', '')
            ->latest('updated_at')
            ->get();

        return response()
            ->view('sitemap', [
                'blogs' => $blogs,
                'lastmod' => $blogs->max('updated_at') ?? now(),
            ])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
