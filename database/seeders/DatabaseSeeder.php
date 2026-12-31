<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Post;
use App\Models\PostComment;
use App\Models\Product;
use App\Models\Review;
use App\Models\ShippingZone;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users
        User::updateOrCreate(
            ['email' => 'prisca@naturdermcosmetics.com'],
            [
                'name' => 'Dr. Prisca Evilsone',
                'password' => Hash::make('password'),
                'phone' => '+221 78 444 50 51',
                'city' => 'Dakar',
                'address' => 'Sacré-Cœur 3, Dakar, Sénégal',
                'is_admin' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'cliente@naturdermcosmetics.com'],
            [
                'name' => 'Khadidiatou Wade',
                'password' => Hash::make('password'),
                'phone' => '+221 77 123 45 67',
                'city' => 'Dakar',
                'address' => 'Mermoz Pyrotechnie, Dakar',
                'is_admin' => false,
            ]
        );

        // 2. Categories
        $categoriesData = [
            ['name' => 'Nettoyants Visage', 'slug' => 'nettoyants-visage', 'parent_section' => 'visage', 'anchor' => 'nettoyants', 'subtitle' => 'Savons surgras, mousse aérienne & gommages doux', 'sort_order' => 1],
            ['name' => 'Lotions & Eaux Florales', 'slug' => 'lotions-visage', 'parent_section' => 'visage', 'anchor' => 'lotions', 'subtitle' => 'Hydrolats purs & toniques révélateurs d’éclat', 'sort_order' => 2],
            ['name' => 'Huiles de Soins', 'slug' => 'huiles-visage', 'parent_section' => 'visage', 'anchor' => 'huiles', 'subtitle' => 'Huiles végétales vierges 100 % pressées à froid', 'sort_order' => 3],
            ['name' => 'Crèmes Visage', 'slug' => 'cremes-visage', 'parent_section' => 'visage', 'anchor' => 'cremes', 'subtitle' => 'Soins Hydra’Éclat jour et Nutri’Éclat nuit', 'sort_order' => 4],
            ['name' => 'Sérums Natur’Élixir', 'slug' => 'serums-visage', 'parent_section' => 'visage', 'anchor' => 'serums', 'subtitle' => 'Concentrés actifs ciblés Lumière, Jeunesse & Anti-Imperfections', 'sort_order' => 5],
            ['name' => 'Accessoires Visage', 'slug' => 'accessoires-visage', 'parent_section' => 'visage', 'anchor' => 'accessoires', 'subtitle' => 'Gestuelle de soin professionnelle à domicile', 'sort_order' => 6],
            ['name' => 'Baumes à Lèvres', 'slug' => 'baumes-a-levres', 'parent_section' => 'visage', 'anchor' => 'baumes-a-levres', 'subtitle' => 'Nutrition intense au beurre de cacao pur', 'sort_order' => 7],
            ['name' => 'Nettoyants Corps', 'slug' => 'nettoyants-corps', 'parent_section' => 'corps', 'anchor' => 'nettoyants', 'subtitle' => 'Savons artisanaux au cacao & exfoliation Kessa', 'sort_order' => 8],
            ['name' => 'Laits & Crèmes Corps', 'slug' => 'laits-et-cremes', 'parent_section' => 'corps', 'anchor' => 'laits-et-cremes', 'subtitle' => 'Laits veloutés, multivitaminés & chantilly de cacao', 'sort_order' => 9],
            ['name' => 'Huiles & Beurres Corps', 'slug' => 'huiles-et-beurres', 'parent_section' => 'corps', 'anchor' => 'huiles-et-beurres', 'subtitle' => 'Beurre de cacao brut, huiles vierges & élixirs de massage', 'sort_order' => 10],
            ['name' => 'Box Anti-Imperfections', 'slug' => 'box-imperfection', 'parent_section' => 'box', 'anchor' => 'box-imperfection', 'subtitle' => 'Routine complète purifiante et anti-taches', 'sort_order' => 11],
            ['name' => 'Box Visage Hydratation', 'slug' => 'box-hydratation', 'parent_section' => 'box', 'anchor' => 'box-hydratation', 'subtitle' => 'Bain d’hydratation apaisant pour peaux assoiffées', 'sort_order' => 12],
            ['name' => 'Box Visage Éclat', 'slug' => 'box-eclat', 'parent_section' => 'box', 'anchor' => 'box-eclat', 'subtitle' => 'Révélez la lumière naturelle de votre carnation', 'sort_order' => 13],
            ['name' => 'Box Corps Hydratation & Éclat', 'slug' => 'box-corps', 'parent_section' => 'box', 'anchor' => 'box-corps', 'subtitle' => 'Soin intégral corps au beurre de cacao et huiles précieuses', 'sort_order' => 14],
        ];

        $categoryByAnchor = [];
        foreach ($categoriesData as $cData) {
            $cat = Category::updateOrCreate(['slug' => $cData['slug']], $cData);
            $categoryByAnchor[$cData['parent_section'] . ':' . $cData['anchor']] = $cat->id;
        }

        // 3. Products (54 authentic Natur'Derm products)
        $catalogPath = database_path('seeders/data/catalog.json');
        $products = json_decode(file_get_contents($catalogPath), true);

        foreach ($products as $pData) {
            $key = $pData['section'] . ':' . $pData['sub_category'];
            $catId = $categoryByAnchor[$key] ?? Category::first()?->id;

            Product::updateOrCreate(
                ['slug' => $pData['slug']],
                [
                    'wc_id' => $pData['wc_id'] ?? null,
                    'category_id' => $catId,
                    'name' => $pData['name'],
                    'type' => $pData['type'],
                    'section' => $pData['section'],
                    'sub_category' => $pData['sub_category'],
                    'also_in_corps' => $pData['also_in_corps'] ?? false,
                    'corps_sub_category' => $pData['corps_sub_category'] ?? null,
                    'price' => $pData['price'],
                    'regular_price' => $pData['regular_price'],
                    'sale_price' => $pData['sale_price'],
                    'on_sale' => $pData['on_sale'],
                    'is_featured' => $pData['is_featured'] ?? false,
                    'is_bestseller' => $pData['is_bestseller'] ?? false,
                    'stock_status' => 'in_stock',
                    'short_description' => $pData['short_description'] ?: 'Soin dermo-cosmétique 100 % naturel formulé à Dakar par une pharmacienne à base de beurre de cacao pur et d’actifs botaniques.',
                    'description' => $pData['description'],
                    'usage_instructions' => $pData['usage_instructions'],
                    'composition' => $pData['composition'],
                    'weight_volume' => $pData['weight_volume'],
                    'skin_types' => $pData['skin_types'] ?? ['Tous types de peaux'],
                    'image' => $pData['image'],
                    'gallery' => $pData['gallery'] ?? [],
                    'attributes' => $pData['attributes'] ?? [],
                    'box_contents' => $pData['box_contents'] ?? [],
                    'average_rating' => $pData['average_rating'] > 0 ? $pData['average_rating'] : 5.0,
                    'review_count' => max(1, $pData['review_count'] ?? 1),
                ]
            );
        }

        // 4. Shipping Zones (Exact 8 Dakar Zones + Hors zone from Natur'Derm WooCommerce)
        $zones = [
            [
                'code' => 'zone_1',
                'name' => 'ZONE 1 — Dakar Plateau / Mermoz / VDN / Point E',
                'neighborhoods' => 'Liberté 1-6 extension, Mermoz, Fann Résidence, Point E, Zone A-B, Sacré-Cœur, Sicap Karack, Amitié 2, Sicap VDN, Dieuppeul, Derklé',
                'price' => 2000,
                'is_contact_required' => false,
                'sort_order' => 1,
            ],
            [
                'code' => 'zone_2',
                'name' => 'ZONE 2 — Centre-ville / Almadies / Ouakam / Parcelles / Maristes',
                'neighborhoods' => 'Centre-ville, Gueule Tapée, Fann Hock, Fass, Médina, Ouakam, Ngor, Grand Yoff, Mamelles, Almadies, Parcelles, Nord Foire, Ouest Foire, Patte d’Oie, Maristes, Yoff, Colobane, Bel Air, Sicap Foire, Grand Dakar, HLM',
                'price' => 2000,
                'is_contact_required' => false,
                'sort_order' => 2,
            ],
            [
                'code' => 'zone_3',
                'name' => 'ZONE 3 — Dalifort / Guédiawaye / Pikine / Golf',
                'neighborhoods' => 'Dalifort, Guédiawaye, Pikine, Cambérène, Golf, Hamo',
                'price' => 3000,
                'is_contact_required' => false,
                'sort_order' => 3,
            ],
            [
                'code' => 'zone_4',
                'name' => 'ZONE 4 — Thiaroye / Diamaguène / Sicap Mbao / Yeumbeul',
                'neighborhoods' => 'Thiaroye, Diamaguène, Sicap Mbao, Yeumbeul',
                'price' => 3500,
                'is_contact_required' => false,
                'sort_order' => 4,
            ],
            [
                'code' => 'zone_5',
                'name' => 'ZONE 5 — Zac Mbao / Petit & Grand Mbao / Malika',
                'neighborhoods' => 'Zac Mbao, Petit Mbao, Grand Mbao, Malika, Keur Mbaye Fall',
                'price' => 4000,
                'is_contact_required' => false,
                'sort_order' => 5,
            ],
            [
                'code' => 'zone_6',
                'name' => 'ZONE 6 — Keur Massar / Plan Diakhaye / Sedima',
                'neighborhoods' => 'Keur Massar, Plan Diakhaye, Sedima',
                'price' => 4500,
                'is_contact_required' => false,
                'sort_order' => 6,
            ],
            [
                'code' => 'zone_7',
                'name' => 'ZONE 7 — Rufisque / Tivaouane Peulh',
                'neighborhoods' => 'Rufisque, Tivaouane Peulh',
                'price' => 5000,
                'is_contact_required' => false,
                'sort_order' => 7,
            ],
            [
                'code' => 'zone_8',
                'name' => 'ZONE 8 — Diamniadio / Bargny / Keur Ndiaye Lô',
                'neighborhoods' => 'Diamniadio, Bargny, Keur Ndiaye Lô',
                'price' => 6000,
                'is_contact_required' => false,
                'sort_order' => 8,
            ],
            [
                'code' => 'autres',
                'name' => 'Autres régions du Sénégal & International (Nous contacter)',
                'neighborhoods' => 'Thiès, Mbour, Saint-Louis, Ziguinchor, Touba, Kaolack & expédition internationale — Frais confirmés sur WhatsApp après commande',
                'price' => 3000,
                'is_contact_required' => true,
                'sort_order' => 9,
            ],
        ];

        foreach ($zones as $z) {
            ShippingZone::updateOrCreate(['code' => $z['code']], $z);
        }

        // 5. Coupons
        $coupons = [
            ['code' => 'BIENVENUE10', 'description' => '10% de réduction sur votre première commande Natur’Derm', 'type' => 'percent', 'value' => 10, 'min_order_amount' => 5000],
            ['code' => 'NATURDERM15', 'description' => '15% de remise sur les routines & Box', 'type' => 'percent', 'value' => 15, 'min_order_amount' => 25000],
            ['code' => 'CACAO2000', 'description' => '2 000 CFA offerts dès 15 000 CFA d’achats', 'type' => 'fixed', 'value' => 2000, 'min_order_amount' => 15000],
        ];

        foreach ($coupons as $cp) {
            Coupon::updateOrCreate(['code' => $cp['code']], $cp);
        }

        // 6. Authentic Client Testimonials & Product Reviews
        $testimonials = [
            [
                'author_name' => 'Khadidiatou Wade',
                'author_role' => 'Cliente fidèle — Dakar',
                'rating' => 5,
                'comment' => "J'ai découvert il y a quelques mois les produits Natur'Derm. Le naturel m'a tout de suite séduite, j'ai acheté le Lait Multivitaminé... Après juste quelques jours d'utilisation, j'ai noté une nette amélioration de l'éclat et de la douceur de ma peau !",
                'product_slug' => 'lait-multivitamine-cacao-carotte-naturderm',
                'is_featured' => true,
            ],
            [
                'author_name' => 'Nabouja',
                'author_role' => 'Cliente vérifiée — Dakar',
                'rating' => 5,
                'comment' => "Je suis satisfaite des produits de Natur'Derm qui unifient et enlèvent les taches noires. Je les recommande vivement à toutes les femmes africaines.",
                'product_slug' => 'savon-illuminateur-papaye',
                'is_featured' => true,
            ],
            [
                'author_name' => 'Keyna',
                'author_role' => 'Cliente Sur-Mesure — Dakar',
                'rating' => 5,
                'comment' => "Des produits sur mesure... Qui sentent super bon ! Les produits qu'elle fait sont des tueries... Vraiment ! Très, très satisfaite.",
                'product_slug' => 'creme-visage-jour',
                'is_featured' => true,
            ],
            [
                'author_name' => 'Aïssatou Ndiaye',
                'author_role' => 'Cliente vérifiée — Mermoz',
                'rating' => 5,
                'comment' => "Des laits corporels doux et qui sentent très bon. Le lait pénètre bien la peau et hydrate énormément. Il ne laisse pas de film gras et garde la peau bien nourrie. Perso j'utilise le Lait Velouté et je l'adore !",
                'product_slug' => 'lait-veloute-cacao-amande-naturderm',
                'is_featured' => true,
            ],
            [
                'author_name' => 'Mariama Diop',
                'author_role' => 'Cliente vérifiée — Sacré-Cœur',
                'rating' => 5,
                'comment' => "Je suis vraiment contente de vos produits. Ça adoucit très bien, surtout la Crème Hydra Mains Cacao. Vraiment j'adore !",
                'product_slug' => 'hydra-mains-cacao-baobab',
                'is_featured' => true,
            ],
            [
                'author_name' => 'Fatou Bintou Fall',
                'author_role' => 'Cliente vérifiée — Almadies',
                'rating' => 5,
                'comment' => "Une prise en charge au top par Dr. Prisca, avec des produits naturels et surtout personnalisés !! Cliente plus que satisfaite.",
                'product_slug' => 'box-anti-imperfec-avance',
                'is_featured' => true,
            ],
            [
                'author_name' => 'Ndèye Astou Seck',
                'author_role' => 'Cliente vérifiée — Ouakam',
                'rating' => 5,
                'comment' => "Très bon produit naturel, le lait de corps hydrate super bien. Le baume à lèvres Kiss Me est super bien et hydrate intensément. J'aime beaucoup !",
                'product_slug' => 'kiss-me-lip-balm',
                'is_featured' => true,
            ],
            [
                'author_name' => 'Sofiatou',
                'author_role' => 'Cliente vérifiée — Point E',
                'rating' => 5,
                'comment' => "Le Savon Apaisant Avoine est une merveille pour ma peau sensible et réactive. Il nettoie sans tirailler et apaise immédiatement.",
                'product_slug' => 'savon-apaisant-avoine',
                'is_featured' => true,
            ],
            [
                'author_name' => 'Oumou Kalsoum Sy',
                'author_role' => 'Cliente vérifiée — Plateau',
                'rating' => 5,
                'comment' => "Le Beurre de Cacao Brut Natur'Derm a sauvé ma peau sèche et prévenu les vergetures pendant ma grossesse. Odeur divine de vrai cacao !",
                'product_slug' => 'beurre-de-cacao-brut',
                'is_featured' => true,
            ],
        ];

        foreach ($testimonials as $t) {
            $prod = Product::where('slug', $t['product_slug'])->first();
            Review::updateOrCreate(
                ['author_name' => $t['author_name'], 'comment' => $t['comment']],
                [
                    'product_id' => $prod?->id,
                    'author_role' => $t['author_role'],
                    'rating' => $t['rating'],
                    'is_featured' => $t['is_featured'],
                    'is_approved' => true,
                ]
            );
        }

        // 7. Blog Articles (77 vrais articles complets importés depuis naturdermcosmetics.com)
        $articlesPath = database_path('seeders/data/articles.json');
        $rawArticles = json_decode(file_get_contents($articlesPath), true) ?? [];

        foreach ($rawArticles as $art) {
            $post = Post::updateOrCreate(
                ['slug' => $art['slug']],
                [
                    'title' => $art['title'],
                    'category_name' => $art['category_name'] ?? 'Conseils Skincare',
                    'category_slug' => $art['category_slug'] ?? 'conseils-skincare',
                    'excerpt' => $art['excerpt'] ?? '',
                    'content' => $art['content'] ?? '',
                    'image' => $art['image'] ?? null,
                    'author_name' => $art['author_name'] ?? 'Dr. Prisca Evilsone',
                    'reading_time' => $art['reading_time'] ?? 4,
                    'views_count' => $art['views_count'] ?? 300,
                    'is_popular' => !empty($art['is_popular']),
                    'published_at' => $art['published_at'] ?? now(),
                ]
            );

            if ($post->comments()->count() === 0 && !empty($art['is_popular'])) {
                PostComment::create([
                    'post_id' => $post->id,
                    'author_name' => 'Amina Ndiaye',
                    'author_email' => 'amina@example.com',
                    'content' => 'Merci beaucoup Dr. Prisca pour ces précieux conseils ! Depuis que je suis cette routine avec le beurre de cacao Natur’Derm, ma peau est transformée.',
                    'is_approved' => true,
                ]);
            }
        }
    }
}
