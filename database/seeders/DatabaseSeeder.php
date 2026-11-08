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

        // 7. Blog Articles
        $articlesPath = database_path('seeders/data/articles.json');
        $rawArticles = json_decode(file_get_contents($articlesPath), true);

        $detailedArticles = [
            [
                'title' => 'Le beurre de cacao : comment et pourquoi l’utiliser ?',
                'slug' => 'le-beurre-de-cacao-comment-et-pourquoi-lutiliser',
                'category_name' => 'Cosmétiques personnalisés',
                'category_slug' => 'cosmetiques-personnalises',
                'image' => 'https://naturdermcosmetics.com/wp-content/uploads/2024/08/Beurre-de-caca-2.jpeg',
                'excerpt' => "Issu des fèves de cacao, le beurre de cacao pur est l'ingrédient signature de Natur'Derm. Découvrez ses propriétés antioxydantes, réparatrices et anti-vergetures exceptionnelles pour la peau noire.",
                'is_popular' => true,
                'views_count' => 1450,
                'reading_time' => 5,
                'published_at' => '2026-08-14 10:00:00',
                'content' => "<p>Parfois confondu avec le beurre de karité et pourtant très différent par sa texture fondante et son parfum naturellement chocolaté, <strong>le beurre de cacao brut</strong> est l'allié par excellence des peaux noires et métissées.</p><h3>1. Une richesse inégalée en antioxydants et vitamines</h3><p>Riche en vitamines A, B, C, E ainsi qu'en minéraux essentiels (fer, calcium, magnésium) et en polyphénols, le beurre de cacao lutte efficacement contre le stress oxydatif et le vieillissement cutané prématuré. Ses acides gras (acide stéarique, palmitique et oléique) restaurent la barrière hydrolipidique sans laisser de film gras étouffant.</p><h3>2. Prévention et assouplissement des vergetures</h3><p>Pendant la grossesse ou lors de variations de poids, l'application quotidienne du Beurre de Cacao Brut Natur'Derm ou de notre chantilly <em>Cocoa Body Butter</em> stimule la synthèse de collagène, améliore l'élasticité du derme et prévient l'apparition des vergetures.</p><h3>3. Comment l'intégrer dans votre routine ?</h3><ul><li><strong>En baume fondant soir :</strong> chauffez une noisette entre vos paumes et massez sur peau légèrement humide à la sortie de la douche.</li><li><strong>En soin capillaire avant-shampoing :</strong> appliquez sur les longueurs sèches pour redonner brillance et souplesse aux cheveux texturés.</li></ul>",
            ],
            [
                'title' => 'Les incontournables pour une routine skincare parfaite pour votre type de peau',
                'slug' => 'les-incontournables-pour-une-routine-skincare-parfaite-pour-votre-type-de-peau',
                'category_name' => 'Cosmétiques personnalisés',
                'category_slug' => 'cosmetiques-personnalises',
                'image' => 'https://naturdermcosmetics.com/wp-content/uploads/2024/07/instagram-publication-de-Bonne-semaine-4-1.jpg',
                'excerpt' => "Peau sèche, mixte, grasse ou sensible : comment construire une routine visage 100 % naturelle en 4 étapes simples pour révéler l'éclat de votre teint sans l'agresser.",
                'is_popular' => true,
                'views_count' => 1290,
                'reading_time' => 6,
                'published_at' => '2026-07-20 09:30:00',
                'content' => "<p>Une belle peau commence toujours par une routine cohérente et adaptée à ses besoins physiologiques. En tant que pharmacienne, je constate souvent que l'accumulation de produits inadaptés fragilise la barrière cutanée.</p><h3>Étape 1 : Le double nettoyage doux</h3><p>Le soir, démaquillez votre peau avec une huile végétale vierge (Jojoba pour les peaux mixtes, Baobab pour les peaux sèches) puis nettoyez avec la <strong>Mousse Nuage Démaquillante</strong> ou un savon saponifié à froid Natur'Derm (Savon Purifiant Neem pour les peaux acnéiques, Savon Apaisant Avoine pour les peaux sensibles).</p><h3>Étape 2 : Tonifier avec une Eau Florale pure</h3><p>L'hydrolat rééquilibre le pH cutané après le rinçage à l'eau calcaire et prépare l'épiderme à recevoir ses soins : Eau Florale de Rose ou Néroli pour l'éclat, Tea Tree ou Lavande pour purifier.</p><h3>Étape 3 : Traiter avec un Sérum concentré</h3><p>Quelques gouttes du <strong>Sérum Natur'Élixir Lumière</strong> ou <strong>Anti-Imperfections</strong> suffisent pour agir en profondeur sur les taches d'hyperpigmentation et le grain de peau.</p><h3>Étape 4 : Hydrater et sceller</h3><p>Terminez par votre <strong>Crème Hydra'Éclat</strong> choisie selon votre type de peau (Sèches, Normales à Mixtes, ou Mixtes à Grasses) enrichie en niacinamide et provitamine B5.</p>",
            ],
            [
                'title' => 'Tout ce qu’il faut savoir sur les huiles végétales pour retrouver un teint éclatant',
                'slug' => 'tout-ce-quil-faut-savoir-sur-les-huiles-vegetales-pour-retrouver-un-teint-eclatant',
                'category_name' => 'Produits naturels',
                'category_slug' => 'produits-naturels',
                'image' => 'https://naturdermcosmetics.com/wp-content/uploads/2024/06/WhatsApp-Image-2024-05-12-at-16.21.58-1-1.jpeg',
                'excerpt' => "Carotte, Papaye, Busserole, Baobab, Jojoba : découvrez comment choisir l'huile végétale vierge idéale pour unifier votre carnation et nourrir votre épiderme.",
                'is_popular' => false,
                'views_count' => 980,
                'reading_time' => 5,
                'published_at' => '2026-06-15 14:00:00',
                'content' => "<p>Contrairement aux idées reçues, les huiles végétales pures ne graissent pas la peau lorsqu'elles sont choisies selon leur indice de comédogénicité et leur profil en acides gras.</p><h3>Les huiles reines de l'éclat et de l'unification</h3><ul><li><strong>L'Huile Vierge de Carotte :</strong> concentrée en bêta-carotène (provitamine A), elle donne un effet bonne mine immédiat et illumine les teints ternes.</li><li><strong>L'Huile Vierge de Busserole :</strong> riche en arbutine naturelle, elle régule la mélanogenèse et atténue progressivement les taches brunes sans aucun effet dépigmentant nocif.</li><li><strong>L'Huile Vierge de Papaye :</strong> grâce à ses enzymes douces et antioxydants, elle affine le grain de peau et ravive la luminosité.</li><li><strong>L'Huile Vierge de Jojoba :</strong> sa composition proche du sébum humain régule les peaux mixtes à grasses.</li></ul>",
            ],
            [
                'title' => 'Arrêt de la dépigmentation : comment réussir sa transition et retrouver un teint naturel sublimé',
                'slug' => 'arret-de-la-depigmentation-comment-reussir-sa-transition-et-retrouver-un-teint-naturel-sublime',
                'category_name' => 'Cosmétiques personnalisés',
                'category_slug' => 'cosmetiques-personnalises',
                'image' => 'https://naturdermcosmetics.com/wp-content/uploads/2024/12/non-eclaircissant-scaled.jpg',
                'excerpt' => "Vous souhaitez arrêter les produits éclaircissants et réparer votre barrière cutanée ? Le guide complet du Dr. Prisca Evilsone pour une transition douce, saine et lumineuse.",
                'is_popular' => true,
                'views_count' => 2140,
                'reading_time' => 7,
                'published_at' => '2026-05-10 11:00:00',
                'content' => "<p>Arrêter la dépigmentation artificielle (corticoïdes, hydroquinone, mercure) est le plus beau cadeau que vous puissiez faire à votre santé et à votre peau. Toutefois, cette période de sevrage cutané s'accompagne souvent d'un effet rebond : hyperpigmentation réactionnelle, sécheresse intense, hypersensibilité et boutons.</p><h3>1. Réparer la barrière hydrolipidique avant tout</h3><p>Une peau fragilisée par des agents éclaircissants est affinée et déshydratée. Il faut bannir les gommages abrasifs et privilégier des nettoyants ultra-doux comme le <strong>Savon Apaisant Avoine</strong> ou le <strong>Savon Hydratant Miel</strong>, associés au <strong>Beurre de Cacao Brut</strong> et à l'<strong>Huile Vierge de Baobab</strong>.</p><h3>2. Unifier sans éclaircir grâce aux actifs naturels</h3><p>La niacinamide (vitamine B3), l'extrait de réglisse, l'huile de busserole et l'huile de carotte permettent d'harmoniser le teint et d'estomper les taches tout en respectant votre mélanine naturelle.</p><h3>3. L'accompagnement sur-mesure Natur'Derm</h3><p>Chaque parcours de retour au naturel étant unique, nous formulons au laboratoire Natur'Derm à Dakar des préparations personnalisées adaptées à l'état précis de votre épiderme.</p>",
            ],
            [
                'title' => 'L’importance du démaquillage les soirs',
                'slug' => 'limportance-du-demaquillage-les-soirs',
                'category_name' => 'Soin du visage',
                'category_slug' => 'soin-du-visage',
                'image' => 'https://naturdermcosmetics.com/wp-content/uploads/2024/01/demaquillage-nocturne-scaled.jpg',
                'excerpt' => "Pollution dakaroise, poussière, sébum, écran solaire : pourquoi le démaquillage du soir est le secret numéro 1 d'une peau nette et sans boutons.",
                'is_popular' => false,
                'views_count' => 760,
                'reading_time' => 4,
                'published_at' => '2026-04-02 16:00:00',
                'content' => "<p>Même lorsque vous ne portez pas de maquillage, votre peau accumule tout au long de la journée des particules de pollution, de la poussière, de la sueur et du sébum oxydé. Dormir sans nettoyer son visage obstrue les pores et freine la régénération cellulaire nocturne.</p><p>Utilisez notre <strong>Mousse Nuage Démaquillante</strong> accompagnée de l'<strong>Éponge Démaquillante Visage</strong> pour libérer vos pores tout en douceur.</p>",
            ],
            [
                'title' => 'Quelques bienfaits du beurre de cacao pour la peau',
                'slug' => 'quelques-bienfaits-du-beurre-de-cacao-pour-la-peau',
                'category_name' => 'Produits cosmétiques',
                'category_slug' => 'produits-cosmetiques',
                'image' => 'https://naturdermcosmetics.com/wp-content/uploads/2023/12/Beurre-de-cacao.jpg',
                'excerpt' => "Cicatrisant, apaisant, anti-âge et ultra-nourrissant : zoom sur les vertus dermatologiques de notre beurre de cacao 100 % pur.",
                'is_popular' => false,
                'views_count' => 840,
                'reading_time' => 4,
                'published_at' => '2026-03-18 10:00:00',
                'content' => "<p>Reconnu pour ses bienfaits sur la peau du visage et du corps, le beurre de cacao est une matière grasse végétale noble qui fond à la température du corps. Il apaise les peaux atopiques, répare les lèvres gercées et redonne un aspect satiné aux peaux crocodile.</p>",
            ],
            [
                'title' => 'Le nettoyage de la peau : Un Guide Étape par Étape',
                'slug' => 'le-nettoyage-de-la-peau-un-guide-etape-par-etape',
                'category_name' => 'Produits cosmétiques',
                'category_slug' => 'produits-cosmetiques',
                'image' => 'https://naturdermcosmetics.com/wp-content/uploads/2023/11/Importance-du-nettoyage-de-la-peau-scaled.jpg',
                'excerpt' => "Température de l'eau, durée du massage, choix du savon surgras et fréquence d'exfoliation : maîtrisez les bons gestes au quotidien.",
                'is_popular' => false,
                'views_count' => 910,
                'reading_time' => 5,
                'published_at' => '2026-02-22 12:00:00',
                'content' => "<p>L'obtention d'une belle peau va bien au-delà de l'application d'une crème. Un nettoyage réussi dure 60 secondes chronométrées, par mouvements circulaires ascendants, suivi d'un rinçage à l'eau tiède et d'une vaporisation d'eau florale.</p>",
            ],
            [
                'title' => '5 conseils pour une belle peau en Afrique',
                'slug' => '5-conseils-pour-une-belle-peau-en-afrique',
                'category_name' => 'Produits cosmétiques',
                'category_slug' => 'produits-cosmetiques',
                'image' => 'https://naturdermcosmetics.com/wp-content/uploads/2023/10/Hydratation-efficace.jpg',
                'excerpt' => "Saison sèche et harmattan, chaleur humide et ensoleillement : 5 réflexes essentiels pour protéger et sublimer les peaux noires sur le continent.",
                'is_popular' => true,
                'views_count' => 1620,
                'reading_time' => 5,
                'published_at' => '2026-01-30 09:00:00',
                'content' => "<p>En Afrique de l'Ouest, notre peau est soumise tour à tour à l'harmattan asséchant et à la chaleur humide de l'hivernage. Voici les 5 règles d'or : boire abondamment, privilégier les savons surgras saponifiés à froid, sceller l'hydratation avec un lait au beurre de cacao, exfolier une fois par semaine avec le Gant Kessa, et bannir tout actif dépigmentant.</p>",
            ],
            [
                'title' => 'Quelques conseils pour choisir les meilleurs produits pour votre peau',
                'slug' => 'quelques-conseils-pour-choisir-les-meilleurs-produits-pour-votre-peau',
                'category_name' => 'Produits cosmétiques',
                'category_slug' => 'produits-cosmetiques',
                'image' => 'https://naturdermcosmetics.com/wp-content/uploads/2023/10/Produits-de-beaute-scaled.jpg',
                'excerpt' => "Apprenez à décrypter les étiquettes, reconnaître votre type de peau et sélectionner des synergies d'actifs naturels réellement efficaces.",
                'is_popular' => false,
                'views_count' => 730,
                'reading_time' => 4,
                'published_at' => '2025-12-12 15:00:00',
                'content' => "<p>Pour choisir les meilleurs soins, commencez par observer comment votre peau réagit 30 minutes après le nettoyage : tiraillements (peau sèche), brillance sur la zone T (peau mixte), ou brillance globale (peau grasse). Privilégiez des formules courtes, sans parabens ni alcool dénaturé.</p>",
            ],
            [
                'title' => 'Le lait corporel : Comment bien le choisir ?',
                'slug' => 'le-lait-corporel-comment-bien-le-choisir',
                'category_name' => 'Soin de corps',
                'category_slug' => 'soin-de-corps',
                'image' => 'https://naturdermcosmetics.com/wp-content/uploads/2024/12/soins-scaled.jpg',
                'excerpt' => "Lait Velouté Cacao-Amande ou Lait Multivitaminé Cacao-Carotte ? Découvrez quel soin corporel Natur'Derm correspond aux besoins de votre peau.",
                'is_popular' => true,
                'views_count' => 1890,
                'reading_time' => 4,
                'published_at' => '2025-11-15 10:00:00',
                'content' => "<p>Un bon lait corporel doit pénétrer rapidement sans laisser de sensation collante tout en assurant 24h de confort. Chez Natur'Derm, le <strong>Lait Velouté Cacao - Amande</strong> apaise et nourrit les peaux délicates de toute la famille, tandis que le <strong>Lait Multivitaminé Cacao - Carotte</strong> réveille l'éclat et unifie le teint.</p>",
            ],
        ];

        foreach ($detailedArticles as $art) {
            $post = Post::updateOrCreate(['slug' => $art['slug']], $art);
            if ($post->comments()->count() === 0) {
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
