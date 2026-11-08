<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function ingredients()
    {
        $cacaoProducts = Product::whereIn('slug', [
            'beurre-de-cacao-brut',
            'creme-corporel-cocoa-body-butter',
            'lait-veloute-cacao-amande-naturderm',
            'lait-multivitamine-cacao-carotte-naturderm',
        ])->get();

        $oilProducts = Product::where('sub_category', 'huiles')->take(4)->get();

        return view('pages.ingredients', compact('cacaoProducts', 'oilProducts'));
    }

    public function about()
    {
        $testimonials = Review::where('is_featured', true)->take(6)->get();
        $bestsellers = Product::where('is_bestseller', true)->take(3)->get();

        return view('pages.about', compact('testimonials', 'bestsellers'));
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function storeContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:40',
            'subject' => 'nullable|string|max:180',
            'message' => 'required|string|max:2500',
        ]);

        ContactMessage::create($validated);

        return back()->with('success', 'Merci ' . $validated['name'] . ' ! Votre message a bien été transmis au Dr. Prisca Evilsone. Nous vous répondrons dans les plus brefs délais.');
    }
}

