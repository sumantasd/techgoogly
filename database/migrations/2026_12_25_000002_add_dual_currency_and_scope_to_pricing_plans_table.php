<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pricing_plans', function (Blueprint $table) {
            $table->string('price_usd')->nullable()->after('price');
            $table->string('price_inr')->nullable()->after('price_usd');
            $table->json('included_scope')->nullable()->after('limitations');
            $table->json('excluded_scope')->nullable()->after('included_scope');
        });

        // Preserve existing USD amounts; never invent INR amounts for numerical plans
        DB::table('pricing_plans')->get()->each(function ($row) {
            $isCustom = stripos((string) $row->price, 'custom') !== false;
            DB::table('pricing_plans')->where('id', $row->id)->update([
                'price_usd' => $row->price,
                'price_inr' => $isCustom ? 'Custom Quote' : null,
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('pricing_plans', function (Blueprint $table) {
            $table->dropColumn(['price_usd', 'price_inr', 'included_scope', 'excluded_scope']);
        });
    }
};
