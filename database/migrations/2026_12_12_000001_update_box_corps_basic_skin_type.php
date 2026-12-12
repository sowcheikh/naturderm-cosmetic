<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('products')
            ->where('slug', 'box-corps-normal')
            ->update(['skin_types' => json_encode(['Peau Normale'])]);
    }

    public function down(): void
    {
        DB::table('products')
            ->where('slug', 'box-corps-normal')
            ->update(['skin_types' => json_encode(['Peaux sensibles', 'Teint terne & Taches'])]);
    }
};

