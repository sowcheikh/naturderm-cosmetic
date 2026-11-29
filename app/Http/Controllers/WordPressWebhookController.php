<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\WordPressSyncService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WordPressWebhookController extends Controller
{
    /**
     * Receive real-time WooCommerce Webhooks (product.created, product.updated, product.deleted)
     * directly from https://naturdermcosmetics.com/wp-admin.
     */
    public function handleWooCommerce(Request $request, WordPressSyncService $syncService): JsonResponse
    {
        $topic = (string) $request->header('X-WC-Webhook-Topic', '');
        $payload = $request->all();

        // Optional HMAC signature verification if WC_WEBHOOK_SECRET is configured
        $secret = config('services.wordpress.wc_webhook_secret');
        if (! empty($secret) && $request->hasHeader('X-WC-Webhook-Signature')) {
            $expected = base64_encode(hash_hmac('sha256', $request->getContent(), $secret, true));
            if (! hash_equals($expected, (string) $request->header('X-WC-Webhook-Signature'))) {
                return response()->json(['status' => 'invalid_signature'], 401);
            }
        }

        if ($topic === 'product.deleted' && ! empty($payload['id'])) {
            Product::where('wc_id', (int) $payload['id'])->delete();

            return response()->json(['status' => 'deleted', 'wc_id' => $payload['id']]);
        }

        if (! empty($payload['id']) && ! empty($payload['name'])) {
            $action = $syncService->upsertProductFromStoreApi($payload);

            return response()->json([
                'status' => 'ok',
                'action' => $action,
                'wc_id' => $payload['id'],
            ]);
        }

        return response()->json(['status' => 'ping_ok']);
    }

    /**
     * Manual 1-click synchronization trigger.
     */
    public function triggerSync(WordPressSyncService $syncService): RedirectResponse
    {
        $stats = $syncService->syncProducts();
        $posts = $syncService->syncPosts(20);

        return back()->with(
            'success',
            "Synchronisation WordPress réussie : {$stats['synced']} produits ({$stats['created']} nouveaux, {$stats['updated']} mis à jour) et {$posts} articles actualisés."
        );
    }
}
