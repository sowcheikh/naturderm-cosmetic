<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($search = trim((string) $request->query('q', $request->query('s', '')))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhere('composition', 'like', "%{$search}%");
            });
        }

        if ($section = $request->query('section')) {
            if ($section === 'corps') {
                $query->where(function ($q) {
                    $q->where('section', 'corps')->orWhere('also_in_corps', true);
                });
            } else {
                $query->where('section', $section);
            }
        }

        if ($sub = $request->query('categorie')) {
            $query->where(function ($q) use ($sub) {
                $q->where('sub_category', $sub)->orWhere('corps_sub_category', $sub);
            });
        }

        if ($skin = $request->query('peau')) {
            $query->where('skin_types', 'like', "%{$skin}%");
        }

        if ($request->boolean('promo')) {
            $query->where('on_sale', true);
        }

        $sort = $request->query('orderby', 'latest');
        match ($sort) {
            'price' => $query->orderBy('price', 'asc'),
            'price-desc' => $query->orderBy('price', 'desc'),
            'popularity' => $query->orderByDesc('is_bestseller')->orderByDesc('review_count'),
            'rating' => $query->orderByDesc('average_rating'),
            default => $query->orderByDesc('is_bestseller')->orderBy('id', 'asc'),
        };

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('sort_order')->get();
        $testimonials = Review::where('is_featured', true)->take(4)->get();
        $totalCount = Product::count();

        return view('pages.shop', compact('products', 'categories', 'testimonials', 'totalCount', 'sort'));
    }

    public function visage()
    {
        $visageProducts = Product::where('section', 'visage')->get();

        $sections = [
            'nettoyants' => [
                'title' => 'Nettoyants & Démaquillants',
                'subtitle' => 'Savons saponifiés à froid, mousse nuage aérienne, gommage doux et masque multivitaminé pour purifier sans agresser.',
                'badge' => 'Étape 1 — Purifier',
                'products' => $visageProducts->where('sub_category', 'nettoyants'),
            ],
            'lotions' => [
                'title' => 'Lotions Toniques & Eaux Florales',
                'subtitle' => 'Hydrolats 100 % purs et lotion Pur’Éclat pour rééquilibrer le pH cutané, resserrer les pores et réveiller le teint.',
                'badge' => 'Étape 2 — Tonifier',
                'products' => $visageProducts->where('sub_category', 'lotions'),
            ],
            'serums' => [
                'title' => 'Sérums Concentrés Natur’Élixir',
                'subtitle' => 'Des élixirs dermo-actifs ciblés (Lumière, Jeunesse, Anti-Imperfections) pour traiter en profondeur.',
                'badge' => 'Étape 3 — Traiter',
                'products' => $visageProducts->where('sub_category', 'serums'),
            ],
            'cremes' => [
                'title' => 'Crèmes Visage Jour & Nuit',
                'subtitle' => 'Soins Hydra’Éclat (enrichis en niacinamide et provitamine B5) et Crème Nuit Nutri’Éclat au toucher non gras.',
                'badge' => 'Étape 4 — Hydrater',
                'products' => $visageProducts->where('sub_category', 'cremes'),
            ],
            'huiles' => [
                'title' => 'Huiles de Soins Vierges',
                'subtitle' => 'Huiles végétales vierges pressées à froid (Jojoba, Busserole, Papaye, Carotte, Baobab, Coco) pour sceller l’hydratation.',
                'badge' => 'Étape 5 — Nourrir & Unifier',
                'products' => $visageProducts->where('sub_category', 'huiles'),
            ],
            'baumes-a-levres' => [
                'title' => 'Baumes à Lèvres KISS ME',
                'subtitle' => 'Soin réparateur fondant au beurre de cacao pur décliné en 6 parfums naturels gourmands.',
                'badge' => 'Soin Lèvres',
                'products' => $visageProducts->where('sub_category', 'baumes-a-levres'),
            ],
            'accessoires' => [
                'title' => 'Accessoires Visage',
                'subtitle' => 'Les indispensables pour appliquer vos masques et nettoyer votre visage tout en douceur.',
                'badge' => 'Gestuelle Beauté',
                'products' => $visageProducts->where('sub_category', 'accessoires'),
            ],
        ];

        return view('pages.category-visage', compact('sections'));
    }

    public function corps()
    {
        $allCorps = Product::where('section', 'corps')->orWhere('also_in_corps', true)->get();

        $sections = [
            'nettoyants' => [
                'title' => 'Nettoyants & Exfoliants Corps',
                'subtitle' => 'Savons surgras au beurre de cacao et Gant Exfoliant Kessa 100 % viscose pour une peau lisse et douce.',
                'badge' => 'Étape 1 — Nettoyer & Gommer',
                'products' => $allCorps->filter(fn ($p) => $p->sub_category === 'nettoyants' || $p->corps_sub_category === 'nettoyants'),
            ],
            'laits-et-cremes' => [
                'title' => 'Laits Corporels & Crèmes au Beurre de Cacao',
                'subtitle' => 'Lait Velouté Cacao-Amande, Lait Multivitaminé Cacao-Carotte, chantilly Cocoa Body Butter et Crème Hydra Mains.',
                'badge' => 'Étape 2 — Hydrater & Unifier',
                'products' => $allCorps->filter(fn ($p) => $p->sub_category === 'laits-et-cremes' || $p->corps_sub_category === 'laits-et-cremes'),
            ],
            'huiles-et-beurres' => [
                'title' => 'Huiles Précieuses, Beurre de Cacao Brut & Massage',
                'subtitle' => 'Beurre de Cacao Brut 100 % pur, Huile nacrée Sublim’Oil, huiles de massage Energy & Xtasya et huiles vierges.',
                'badge' => 'Étape 3 — Sublimer & Assouplir',
                'products' => $allCorps->filter(fn ($p) => $p->sub_category === 'huiles-et-beurres' || $p->corps_sub_category === 'huiles-et-beurres'),
            ],
        ];

        return view('pages.category-corps', compact('sections'));
    }

    public function boxHub()
    {
        $boxes = Product::where('section', 'box')->get();
        return view('pages.category-box', compact('boxes'));
    }

    public function boxVisage()
    {
        $boxes = Product::where('section', 'box')
            ->whereIn('sub_category', ['box-imperfection', 'box-hydratation', 'box-eclat'])
            ->get();

        return view('pages.category-box-visage', compact('boxes'));
    }

    public function boxSubCategory(string $type)
    {
        $config = match ($type) {
            'corps' => [
                'sub_category' => 'box-corps',
                'title' => 'Box Corps — Hydratation & Éclat',
                'subtitle' => 'Prenez soin de votre peau de la tête aux pieds avec la Box Corps Natur’Derm. Spécialement conçue pour hydrater, raffermir et nourrir la peau en profondeur.',
                'Tagline' => 'Ultra nourrissante, à base de beurre de cacao pur et d’huiles végétales vierges',
                'highlights' => [
                    'Ultra nourrissante, 0 % produits chimiques ni éclaircissants',
                    'À base de beurre de cacao brut, huiles végétales et exfoliant naturel',
                    'Redonne de l’éclat et adoucit durablement les zones rugueuses',
                ],
            ],
            'imperfection' => [
                'sub_category' => 'box-imperfection',
                'title' => 'Box Anti-Imperfections',
                'subtitle' => 'Taches brunes, acné ou boutons persistants ? La Box Anti-Imperfections purifie la peau, régule l’excès de sébum et accélère la cicatrisation naturelle.',
                'Tagline' => 'Bye-bye boutons, excès de sébum & taches d’hyperpigmentation',
                'highlights' => [
                    'Réduit visiblement les boutons, taches brunes et inflammations',
                    'Purifie en profondeur grâce au Neem, Tea Tree et Niacinamide sans agresser',
                    'Formule testée et approuvée sur les peaux à imperfections',
                ],
            ],
            'hydratation' => [
                'sub_category' => 'box-hydratation',
                'title' => 'Box Visage — Hydratation',
                'subtitle' => 'Le souffle d’hydratation dont votre peau a besoin ! Chaque peau, qu’elle soit sèche, mixte ou sensible, retrouve souplesse et confort immédiat.',
                'Tagline' => 'Un bain de fraîcheur et de nutrition au quotidien',
                'highlights' => [
                    'Restaure la barrière hydrolipidique des peaux déshydratées ou sensibles',
                    'Toucher velouté non gras adapté au climat sénégalais',
                    'Ingrédients apaisants : Beurre de Cacao, Avoine, Miel, Aloe Vera & Provitamine B5',
                ],
            ],
            default => [
                'sub_category' => 'box-eclat',
                'title' => 'Box Visage — Éclat & Lumière',
                'subtitle' => 'Ton éclat, ton identité ! La Box Éclat sublime votre carnation naturelle, révèle la vitalité de votre peau et unifie le teint en douceur.',
                'Tagline' => 'Effet bonne mine & teint lumineux 100 % naturel',
                'highlights' => [
                    'Illumine les teints ternes grâce à la Papaye, Carotte et Busserole',
                    'Estompe les irrégularités de teint sans aucun agent dépigmentant',
                    'Résultats visibles dès 14 jours : teint plus lumineux, peau plus lisse',
                ],
            ],
        };

        $boxes = Product::where('sub_category', $config['sub_category'])->get();
        $otherBoxes = Product::where('section', 'box')->where('sub_category', '!=', $config['sub_category'])->take(3)->get();

        return view('pages.category-box-detail', compact('config', 'boxes', 'otherBoxes', 'type'));
    }

    public function show(string $slug)
    {
        $product = Product::where('slug', $slug)->with('reviews')->firstOrFail();

        $relatedProducts = Product::where('id', '!=', $product->id)
            ->where(function ($q) use ($product) {
                $q->where('sub_category', $product->sub_category)
                    ->orWhere('section', $product->section);
            })
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('pages.product-show', compact('product', 'relatedProducts'));
    }

    public function storeReview(Request $request, string $slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'author_name' => 'required|string|max:100',
            'author_email' => 'required|email|max:150',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1500',
        ]);

        Review::create([
            'product_id' => $product->id,
            'author_name' => $validated['author_name'],
            'author_email' => $validated['author_email'],
            'author_role' => 'Cliente vérifiée',
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
            'is_approved' => true,
        ]);

        $avg = $product->reviews()->avg('rating') ?: 5;
        $cnt = $product->reviews()->count();
        $product->update([
            'average_rating' => round($avg, 2),
            'review_count' => $cnt,
        ]);

        return back()->with('success', 'Merci ! Votre avis a été publié avec succès.');
    }
}

