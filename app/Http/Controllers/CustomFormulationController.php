<?php

namespace App\Http\Controllers;

use App\Models\CustomFormulation;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CustomFormulationController extends Controller
{
    public function index(Request $request)
    {
        $recommendedBox = null;
        $recommendedProducts = collect();

        if ($skinType = $request->query('skin_type')) {
            if (str_contains(strtolower($skinType), 'imperfection') || str_contains(strtolower($skinType), 'grasse')) {
                $recommendedBox = Product::where('slug', 'box-anti-imperfec-avance')->first();
                $recommendedProducts = Product::whereIn('slug', ['savon-purifiant-neem', 'eau-florale-tea-tree', 'naturelixir-anti-imperfections', 'creme-visage-jour-hydraeclat-peaux-mixtes-a-grasses'])->get();
            } elseif (str_contains(strtolower($skinType), 'sèche') || str_contains(strtolower($skinType), 'sensible')) {
                $recommendedBox = Product::where('slug', 'box-visage-normal-avance')->first();
                $recommendedProducts = Product::whereIn('slug', ['savon-apaisant-avoine', 'beurre-de-cacao-brut', 'creme-hydraeclat-seches', 'lait-veloute-cacao-amande-naturderm'])->get();
            } else {
                $recommendedBox = Product::where('slug', 'box-visage-eclat-avance')->first();
                $recommendedProducts = Product::whereIn('slug', ['savon-illuminateur-papaye', 'naturelixir-lumiere', 'huile-vierge-carotte', 'lait-multivitamine-cacao-carotte-naturderm'])->get();
            }
        }

        return view('pages.custom-formulation', compact('recommendedBox', 'recommendedProducts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:120',
            'phone' => 'required|string|max:40',
            'email' => 'nullable|email|max:150',
            'skin_type' => 'required|string|max:80',
            'concerns' => 'nullable|array',
            'preferred_ingredients' => 'nullable|array',
            'desired_products' => 'nullable|array',
            'stopping_depigmentation' => 'nullable|boolean',
            'message' => 'nullable|string|max:2000',
        ]);

        $reference = 'DIAG-' . strtoupper(Str::random(6));

        $formulation = CustomFormulation::create([
            'reference' => $reference,
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'skin_type' => $validated['skin_type'],
            'concerns' => $validated['concerns'] ?? [],
            'preferred_ingredients' => $validated['preferred_ingredients'] ?? [],
            'desired_products' => $validated['desired_products'] ?? [],
            'stopping_depigmentation' => $request->boolean('stopping_depigmentation'),
            'message' => $validated['message'] ?? null,
        ]);

        return redirect()
            ->route('custom.index', ['skin_type' => $validated['skin_type']])
            ->with('formulation_created', $formulation->toArray());
    }
}

