<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomFormulationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\WordPressWebhookController;
use Illuminate\Support\Facades\Route;

// Accueil
Route::get('/', [HomeController::class, 'index'])->name('home');

// Boutique & Catalogue
Route::get('/boutique', [ShopController::class, 'index'])->name('shop.index');
Route::get('/categorie-visage', [ShopController::class, 'visage'])->name('shop.visage');
Route::get('/categorie-corps', [ShopController::class, 'corps'])->name('shop.corps');

// Écosystème Box Natur'Derm (toutes les pages du site original)
Route::get('/categorie-box', [ShopController::class, 'boxHub'])->name('shop.box');
Route::get('/categorie-box-visage', [ShopController::class, 'boxVisage'])->name('shop.box.visage');
Route::get('/categorie-box-corps', fn () => app(ShopController::class)->boxSubCategory('corps'))->name('shop.box.corps');
Route::get('/categorie-box-imperfection', fn () => app(ShopController::class)->boxSubCategory('imperfection'))->name('shop.box.imperfection');
Route::get('/categorie-box-hydratation', fn () => app(ShopController::class)->boxSubCategory('hydratation'))->name('shop.box.hydratation');
Route::get('/categorie-box-eclat', fn () => app(ShopController::class)->boxSubCategory('eclat'))->name('shop.box.eclat');

// Fiche Produit & Avis
Route::get('/produit/{slug}', [ShopController::class, 'show'])->name('product.show');
Route::post('/produit/{slug}/avis', [ShopController::class, 'storeReview'])->name('product.review.store');

// Diagnostic & Formulation Sur-Mesure
Route::get('/sur-mesure', [CustomFormulationController::class, 'index'])->name('custom.index');
Route::post('/sur-mesure', [CustomFormulationController::class, 'store'])->name('custom.store');

// Pages Institutionnelles
Route::get('/ingredients', [PageController::class, 'ingredients'])->name('pages.ingredients');
Route::get('/a-propos', [PageController::class, 'about'])->name('pages.about');
Route::get('/contact', [PageController::class, 'contact'])->name('pages.contact');
Route::post('/contact', [PageController::class, 'storeContact'])->name('pages.contact.store');

// Blog & Articles
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::post('/blog/{slug}/commentaires', [BlogController::class, 'storeComment'])->name('blog.comment.store');

// Panier & Codes Promo
Route::get('/panier', [CartController::class, 'index'])->name('cart.index');
Route::post('/panier/ajouter', [CartController::class, 'add'])->name('cart.add');
Route::post('/panier/mettre-a-jour', [CartController::class, 'update'])->name('cart.update');
Route::post('/panier/zone', [CartController::class, 'updateZone'])->name('cart.zone');
Route::delete('/panier/retirer/{rowId}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/panier/code-promo', [CartController::class, 'applyCoupon'])->name('cart.coupon.apply');
Route::delete('/panier/code-promo', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');

// Tunnel de Commande & Confirmation
Route::get('/commander', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/commander', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/commande-confirmee/{orderNumber}', [CheckoutController::class, 'confirmation'])->name('checkout.confirmation');

// Espace Client (Mon Compte)
Route::get('/mon-compte', [AccountController::class, 'index'])->name('account.index');
Route::post('/mon-compte/connexion', [AccountController::class, 'login'])->name('account.login');
Route::post('/mon-compte/inscription', [AccountController::class, 'register'])->name('account.register');
Route::post('/mon-compte/deconnexion', [AccountController::class, 'logout'])->name('account.logout');

// Pont de Synchronisation WordPress / WooCommerce (Webhooks en temps réel & Synchronisation manuelle)
Route::post('/webhooks/woocommerce', [WordPressWebhookController::class, 'handleWooCommerce'])->name('webhooks.woocommerce');
Route::post('/admin/wp-sync', [WordPressWebhookController::class, 'triggerSync'])->name('admin.wp.sync');
