<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $eclatCategoryId = DB::table('categories')->where('slug', 'box-eclat')->value('id');

        DB::table('products')
            ->where('slug', 'box-hydratant-basique')
            ->update(array_filter([
                'sub_category' => 'box-eclat',
                'category_id' => $eclatCategoryId,
            ]));
    }

    public function down(): void
    {
        $hydratationCategoryId = DB::table('categories')->where('slug', 'box-hydratation')->value('id');

        DB::table('products')
            ->where('slug', 'box-hydratant-basique')
            ->update(array_filter([
                'sub_category' => 'box-hydratation',
                'category_id' => $hydratationCategoryId,
            ]));
    }
};
