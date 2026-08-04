<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add new foreign key column
        Schema::table('items', function (Blueprint $table) {
            $table->unsignedBigInteger('new_product_id')->nullable()->after('id');
        });

        // Migrate data
        $items = DB::table('items')->get();
        foreach ($items as $item) {
            $product = DB::table('products')->where('sku', $item->product_id)->first();
            if (!$product) {
                $productId = DB::table('products')->insertGetId([
                    'name' => $item->product_name,
                    'sku' => $item->product_id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $productId = $product->id;
            }

            DB::table('items')
                ->where('id', $item->id)
                ->update(['new_product_id' => $productId]);
        }

        // Make it not null and drop old columns
        Schema::table('items', function (Blueprint $table) {
            // Drop old string columns
            $table->dropColumn('product_id');
            $table->dropColumn('product_name');
        });

        // Rename the new column to product_id and add foreign constraint
        Schema::table('items', function (Blueprint $table) {
            $table->renameColumn('new_product_id', 'product_id');
        });

        Schema::table('items', function (Blueprint $table) {
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            $table->string('product_name')->nullable();
            $table->string('old_product_id')->nullable(); // Can't easily reverse if we drop original name
        });

        Schema::table('items', function (Blueprint $table) {
            $table->renameColumn('product_id', 'new_product_id');
            $table->renameColumn('old_product_id', 'product_id');
        });
    }
};
