<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->string('city')->default('Dakar')->after('phone');
            $table->string('address')->nullable()->after('city');
            $table->boolean('is_admin')->default(false)->after('address');
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('parent_section')->default('visage'); // visage, corps, box, accessoires
            $table->string('anchor')->nullable(); // nettoyants, lotions, huiles, cremes, serums, accessoires, laits-et-cremes, huiles-et-beurres
            $table->string('subtitle')->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('wc_id')->nullable();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('type')->default('simple'); // simple, variable, box
            $table->string('section')->default('visage'); // visage, corps, box
            $table->string('sub_category')->nullable(); // nettoyants, lotions, huiles, cremes, serums, accessoires, baumes-a-levres, laits-et-cremes, huiles-et-beurres, box-visage, box-corps, box-imperfection, box-hydratation, box-eclat
            $table->boolean('also_in_corps')->default(false);
            $table->string('corps_sub_category')->nullable();
            $table->integer('price'); // FCFA
            $table->integer('regular_price'); // FCFA
            $table->integer('sale_price')->nullable(); // FCFA
            $table->boolean('on_sale')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_bestseller')->default(false);
            $table->string('stock_status')->default('in_stock');
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->text('usage_instructions')->nullable();
            $table->text('composition')->nullable();
            $table->string('weight_volume')->nullable();
            $table->json('skin_types')->nullable();
            $table->string('image')->nullable();
            $table->json('gallery')->nullable();
            $table->json('attributes')->nullable(); // variations e.g. Contenance, Couleur, Parfum + variation price overrides
            $table->json('box_contents')->nullable();
            $table->decimal('average_rating', 3, 2)->default(5.00);
            $table->integer('review_count')->default(0);
            $table->timestamps();
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('author_name');
            $table->string('author_email')->nullable();
            $table->string('author_role')->default('Cliente vérifiée');
            $table->unsignedTinyInteger('rating')->default(5);
            $table->text('comment');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_approved')->default(true);
            $table->timestamps();
        });

        Schema::create('shipping_zones', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->text('neighborhoods');
            $table->integer('price')->default(2000); // FCFA
            $table->boolean('is_contact_required')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('description')->nullable();
            $table->enum('type', ['percent', 'fixed'])->default('percent');
            $table->integer('value');
            $table->integer('min_order_amount')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('phone');
            $table->string('email');
            $table->string('country')->default('Sénégal');
            $table->string('city')->default('Dakar');
            $table->string('address_1');
            $table->string('address_2')->nullable();
            $table->boolean('ship_to_different_address')->default(false);
            $table->json('shipping_address_data')->nullable();
            $table->foreignId('shipping_zone_id')->nullable()->constrained()->nullOnDelete();
            $table->string('shipping_method_label');
            $table->integer('shipping_cost')->default(0);
            $table->integer('subtotal');
            $table->integer('discount_amount')->default(0);
            $table->string('coupon_code')->nullable();
            $table->integer('total');
            $table->string('payment_method')->default('cod'); // cod, wave, orange_money
            $table->string('payment_status')->default('pending');
            $table->string('status')->default('pending'); // pending, confirmed, shipping, delivered, cancelled
            $table->text('order_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product_name');
            $table->string('product_image')->nullable();
            $table->string('variation_label')->nullable();
            $table->integer('unit_price');
            $table->integer('quantity');
            $table->integer('line_total');
            $table->timestamps();
        });

        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category_name')->default('Cosmétiques personnalisés');
            $table->string('category_slug')->default('cosmetiques-personnalises');
            $table->text('excerpt')->nullable();
            $table->longText('content');
            $table->string('image')->nullable();
            $table->string('author_name')->default('Dr. Prisca Evilsone');
            $table->integer('reading_time')->default(4);
            $table->integer('views_count')->default(120);
            $table->boolean('is_popular')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('post_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();
            $table->string('author_name');
            $table->string('author_email');
            $table->text('content');
            $table->boolean('is_approved')->default(true);
            $table->timestamps();
        });

        Schema::create('custom_formulations', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->string('full_name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('skin_type');
            $table->json('concerns')->nullable();
            $table->json('preferred_ingredients')->nullable();
            $table->json('desired_products')->nullable();
            $table->boolean('stopping_depigmentation')->default(false);
            $table->text('message')->nullable();
            $table->string('status')->default('new');
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('subject')->nullable();
            $table->text('message');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('custom_formulations');
        Schema::dropIfExists('post_comments');
        Schema::dropIfExists('posts');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('coupons');
        Schema::dropIfExists('shipping_zones');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'city', 'address', 'is_admin']);
        });
    }
};

