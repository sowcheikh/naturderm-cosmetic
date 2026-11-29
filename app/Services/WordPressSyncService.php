<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Order;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class WordPressSyncService
{
    protected string $baseUrl;
    protected ?string $consumerKey;
    protected ?string $consumerSecret;

    public function __construct()
    {
        $this->baseUrl = config('services.wordpress.url', 'https://naturdermcosmetics.com');
        $this->consumerKey = config('services.wordpress.wc_consumer_key');
        $this->consumerSecret = config('services.wordpress.wc_consumer_secret');
    }

    /**
     * Synchronize all products from WordPress / WooCommerce Store API.
     *
     * @return array{synced: int, created: int, updated: int}
     */
    public function syncProducts(): array
    {
        $page = 1;
        $synced = 0;
        $created = 0;
        $updated = 0;

        do {
            $response = Http::timeout(25)
                ->acceptJson()
                ->get("{$this->baseUrl}/wp-json/wc/store/products", [
                    'per_page' => 50,
                    'page' => $page,
                ]);

            if (! $response->successful()) {
                break;
            }

            $items = $response->json();
            if (! is_array($items) || count($items) === 0) {
                break;
            }

            foreach ($items as $wcItem) {
                $result = $this->upsertProductFromStoreApi($wcItem);
                $synced++;
                if ($result === 'created') {
                    $created++;
                } else {
                    $updated++;
                }
            }

            $page++;
        } while (count($items) === 50);

        return [
            'synced' => $synced,
            'created' => $created,
            'updated' => $updated,
        ];
    }

    /**
     * Upsert a single product from the WooCommerce Store API (/wp-json/wc/store/products)
     * or WooCommerce REST v3 Webhook payload.
     */
    public function upsertProductFromStoreApi(array $wc): string
    {
        $wcId = (int) ($wc['id'] ?? 0);
        $slug = $wc['slug'] ?? Str::slug($wc['name'] ?? 'produit-' . $wcId);
        $name = html_entity_decode(strip_tags($wc['name'] ?? 'Produit Natur\'Derm'), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        // Prices in Store API are in minor units or integers depending on currency_minor_unit
        if (isset($wc['prices']) && is_array($wc['prices'])) {
            $minorUnit = (int) ($wc['prices']['currency_minor_unit'] ?? 0);
            $divisor = $minorUnit > 0 ? (10 ** $minorUnit) : 1;
            $price = (int) round(((int) ($wc['prices']['price'] ?? 0)) / $divisor);
            $regularPrice = (int) round(((int) ($wc['prices']['regular_price'] ?? $price)) / $divisor);
            $salePrice = ! empty($wc['prices']['sale_price'])
                ? (int) round(((int) $wc['prices']['sale_price']) / $divisor)
                : null;
        } else {
            // REST API v3 webhook payload
            $price = (int) round((float) ($wc['price'] ?? 0));
            $regularPrice = (int) round((float) ($wc['regular_price'] ?? $price));
            $salePrice = ! empty($wc['sale_price']) ? (int) round((float) $wc['sale_price']) : null;
        }

        $onSale = (bool) ($wc['on_sale'] ?? ($salePrice && $salePrice < $regularPrice));

        // Images
        $images = collect($wc['images'] ?? [])
            ->map(fn ($img) => $img['src'] ?? null)
            ->filter()
            ->values()
            ->all();

        $mainImage = $images[0] ?? 'https://naturdermcosmetics.com/wp-content/uploads/2024/12/soins-scaled.jpg';

        // Map Categories to Section & Sub-Category
        [$section, $subCategory, $alsoInCorps, $corpsSubCategory] = $this->resolveSectionAndSubCategory(
            $wc['categories'] ?? [],
            $name,
            $slug
        );

        $category = Category::where('parent_section', $section)
            ->where('anchor', $subCategory)
            ->first() ?? Category::first();

        $existing = Product::where('wc_id', $wcId)->orWhere('slug', $slug)->first();

        $shortDesc = trim(strip_tags(html_entity_decode($wc['short_description'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        $fullDesc = trim(strip_tags(html_entity_decode($wc['description'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8')));

        $type = $section === 'box' ? 'box' : (($wc['type'] ?? 'simple') === 'variable' ? 'variable' : 'simple');

        $stockStatus = ($wc['is_in_stock'] ?? true) && (($wc['stock_status'] ?? 'instock') !== 'outofstock')
            ? 'in_stock'
            : 'out_of_stock';

        $data = [
            'wc_id' => $wcId ?: $existing?->wc_id,
            'category_id' => $existing?->category_id ?? $category?->id,
            'name' => $name,
            'slug' => $existing?->slug ?? $slug,
            'type' => $existing?->type ?? $type,
            'section' => $existing?->section ?? $section,
            'sub_category' => $existing?->sub_category ?? $subCategory,
            'also_in_corps' => $existing?->also_in_corps ?? $alsoInCorps,
            'corps_sub_category' => $existing?->corps_sub_category ?? $corpsSubCategory,
            'price' => $price > 0 ? $price : ($existing?->price ?? 5000),
            'regular_price' => $regularPrice > 0 ? $regularPrice : ($existing?->regular_price ?? $price),
            'sale_price' => $salePrice,
            'on_sale' => $onSale,
            'stock_status' => $stockStatus,
            'short_description' => $shortDesc ?: ($existing?->short_description ?: 'Soin dermo-cosmétique 100 % naturel formulé à Dakar par une pharmacienne.'),
            'description' => $fullDesc ?: ($existing?->description ?: $shortDesc),
            'usage_instructions' => $existing?->usage_instructions ?: 'Appliquer quotidiennement sur une peau propre et sèche en massant délicatement jusqu’à absorption complète.',
            'composition' => $existing?->composition ?: 'Beurre de cacao 100 % pur, huiles végétales vierges pressées à froid, actifs botaniques naturels.',
            'weight_volume' => $existing?->weight_volume,
            'skin_types' => $existing?->skin_types ?? ['Tous types de peaux'],
            'image' => $mainImage,
            'gallery' => count($images) > 0 ? $images : ($existing?->gallery ?? [$mainImage]),
            'attributes' => $existing?->attributes ?? [],
            'box_contents' => $existing?->box_contents ?? [],
        ];

        if ($existing) {
            $existing->update($data);

            return 'updated';
        }

        Product::create($data);

        return 'created';
    }

    /**
     * Synchronize blog posts from WordPress REST API (/wp-json/wp/v2/posts?_embed).
     */
    public function syncPosts(int $limit = 20): int
    {
        $response = Http::timeout(20)
            ->acceptJson()
            ->get("{$this->baseUrl}/wp-json/wp/v2/posts", [
                'per_page' => min(50, $limit),
                '_embed' => 1,
            ]);

        if (! $response->successful() || ! is_array($response->json())) {
            return 0;
        }

        $count = 0;
        foreach ($response->json() as $wpPost) {
            $slug = $wpPost['slug'] ?? null;
            if (! $slug) {
                continue;
            }

            $title = html_entity_decode(strip_tags($wpPost['title']['rendered'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $excerpt = trim(strip_tags(html_entity_decode($wpPost['excerpt']['rendered'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8')));
            $content = $wpPost['content']['rendered'] ?? '';
            $featuredMedia = $wpPost['_embedded']['wp:featuredmedia'][0]['source_url'] ?? null;
            $term = $wpPost['_embedded']['wp:term'][0][0] ?? null;

            $existing = Post::where('slug', $slug)->first();

            Post::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $title ?: ($existing?->title ?? 'Article Natur\'Derm'),
                    'category_name' => $term['name'] ?? ($existing?->category_name ?? 'Conseils Beauté'),
                    'category_slug' => $term['slug'] ?? ($existing?->category_slug ?? 'conseils-beaute'),
                    'image' => $featuredMedia ?: ($existing?->image ?? 'https://naturdermcosmetics.com/wp-content/uploads/2024/12/soins-scaled.jpg'),
                    'excerpt' => $excerpt ?: ($existing?->excerpt ?? Str::limit(strip_tags($content), 180)),
                    'content' => $content ?: ($existing?->content ?? "<p>{$excerpt}</p>"),
                    'reading_time' => $existing?->reading_time ?? max(3, (int) ceil(str_word_count(strip_tags($content)) / 180)),
                    'published_at' => $wpPost['date'] ?? ($existing?->published_at ?? now()),
                ]
            );

            $count++;
        }

        return $count;
    }

    /**
     * Push a new Laravel Order to WooCommerce back-office (/wp-json/wc/v3/orders)
     * when WC_CONSUMER_KEY and WC_CONSUMER_SECRET are configured.
     */
    public function pushOrderToWooCommerce(Order $order): bool
    {
        if (empty($this->consumerKey) || empty($this->consumerSecret)) {
            return false;
        }

        try {
            $lineItems = $order->items->map(function ($item) {
                $payload = [
                    'name' => $item->product_name . ($item->variation_label ? " ({$item->variation_label})" : ''),
                    'quantity' => $item->quantity,
                    'total' => (string) $item->line_total,
                ];
                if ($item->product && $item->product->wc_id) {
                    $payload['product_id'] = (int) $item->product->wc_id;
                }

                return $payload;
            })->values()->all();

            $response = Http::withBasicAuth($this->consumerKey, $this->consumerSecret)
                ->timeout(15)
                ->post("{$this->baseUrl}/wp-json/wc/v3/orders", [
                    'payment_method' => $order->payment_method,
                    'payment_method_title' => $order->paymentMethodLabel(),
                    'set_paid' => false,
                    'billing' => [
                        'first_name' => $order->first_name,
                        'last_name' => $order->last_name,
                        'address_1' => $order->address_1,
                        'address_2' => (string) $order->address_2,
                        'city' => $order->city,
                        'country' => 'SN',
                        'email' => $order->email,
                        'phone' => $order->phone,
                    ],
                    'shipping' => [
                        'first_name' => $order->first_name,
                        'last_name' => $order->last_name,
                        'address_1' => $order->address_1,
                        'city' => $order->city,
                        'country' => 'SN',
                    ],
                    'line_items' => $lineItems,
                    'shipping_lines' => [
                        [
                            'method_id' => 'flat_rate',
                            'method_title' => $order->shippingZone?->name ?? 'Livraison Dakar',
                            'total' => (string) $order->shipping_cost,
                        ],
                    ],
                    'customer_note' => (string) $order->order_notes,
                ]);

            return $response->successful();
        } catch (\Throwable $e) {
            Log::warning('WooCommerce order sync failed: ' . $e->getMessage());

            return false;
        }
    }

    /**
     * Resolve Natur'Derm section and sub_category from WooCommerce categories.
     *
     * @return array{0: string, 1: string, 2: bool, 3: ?string}
     */
    protected function resolveSectionAndSubCategory(array $categories, string $name, string $slug): array
    {
        $catSlugs = collect($categories)->pluck('slug')->map(fn ($s) => strtolower((string) $s))->all();
        $lowerName = mb_strtolower($name);

        if (str_contains($slug, 'box') || str_contains($lowerName, 'box')) {
            if (str_contains($lowerName, 'corps')) {
                return ['box', 'box-corps', false, null];
            }
            if (str_contains($lowerName, 'imperfec') || str_contains($lowerName, 'puret')) {
                return ['box', 'box-imperfection', false, null];
            }
            if (str_contains($lowerName, 'hydrat')) {
                return ['box', 'box-hydratation', false, null];
            }

            return ['box', 'box-eclat', false, null];
        }

        if (in_array('corps', $catSlugs, true) || str_contains($lowerName, 'lait') || str_contains($lowerName, 'cocoa body') || str_contains($lowerName, 'beurre de cacao') || str_contains($lowerName, 'kessa') || str_contains($lowerName, 'mains')) {
            if (str_contains($lowerName, 'lait') || str_contains($lowerName, 'mains') || str_contains($lowerName, 'crème')) {
                return ['corps', 'laits-et-cremes', false, null];
            }
            if (str_contains($lowerName, 'savon') || str_contains($lowerName, 'kessa')) {
                return ['corps', 'nettoyants', false, null];
            }

            return ['corps', 'huiles-et-beurres', false, null];
        }

        if (str_contains($lowerName, 'eau florale') || str_contains($lowerName, 'tonique') || str_contains($lowerName, 'lotion')) {
            return ['visage', 'lotions', false, null];
        }
        if (str_contains($lowerName, 'sérum') || str_contains($lowerName, 'serum') || str_contains($lowerName, 'élixir')) {
            return ['visage', 'serums', false, null];
        }
        if (str_contains($lowerName, 'crème') || str_contains($lowerName, 'creme')) {
            return ['visage', 'cremes', false, null];
        }
        if (str_contains($lowerName, 'huile')) {
            return ['visage', 'huiles', true, 'huiles-et-beurres'];
        }
        if (str_contains($lowerName, 'kiss me') || str_contains($lowerName, 'lèvre') || str_contains($lowerName, 'lip')) {
            return ['visage', 'baumes-a-levres', false, null];
        }
        if (str_contains($lowerName, 'éponge') || str_contains($lowerName, 'brosse')) {
            return ['visage', 'accessoires', false, null];
        }

        return ['visage', 'nettoyants', false, null];
    }
}
