<?php

namespace App\Console\Commands;

use App\Services\WordPressSyncService;
use Illuminate\Console\Command;

class SyncWordPressCommand extends Command
{
    protected $signature = 'wp:sync {--products-only : Synchroniser uniquement les produits WooCommerce} {--posts-only : Synchroniser uniquement les articles WordPress}';

    protected $description = 'Synchronise les produits WooCommerce et articles de blog depuis le back-office WordPress Natur\'Derm';

    public function handle(WordPressSyncService $syncService): int
    {
        $this->info('Synchronisation avec le back-office WordPress (' . config('services.wordpress.url') . ')...');

        if (! $this->option('posts-only')) {
            $stats = $syncService->syncProducts();
            $this->info("Produits WooCommerce synchronisés : {$stats['synced']} ({$stats['created']} créés, {$stats['updated']} mis à jour).");
        }

        if (! $this->option('products-only')) {
            $postsCount = $syncService->syncPosts(20);
            $this->info("Articles WordPress synchronisés : {$postsCount}.");
        }

        $this->info('Synchronisation terminée avec succès.');

        return self::SUCCESS;
    }
}
