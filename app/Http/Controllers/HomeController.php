<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Product;
use App\Models\Review;

class HomeController extends Controller
{
    public function index()
    {
        $bestsellers = Product::where('is_bestseller', true)->take(4)->get();
        if ($bestsellers->count() < 4) {
            $bestsellers = Product::take(4)->get();
        }

        $featuredBoxes = Product::where('section', 'box')->take(3)->get();
        $promoProducts = Product::where('on_sale', true)->take(4)->get();
        $testimonials = Review::where('is_featured', true)->latest()->take(9)->get();
        $latestPosts = Post::orderByDesc('published_at')->take(4)->get();

        return view('pages.home', compact(
            'bestsellers',
            'featuredBoxes',
            'promoProducts',
            'testimonials',
            'latestPosts'
        ));
    }
}

