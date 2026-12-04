<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * LAB9 – complète les tables reprises du LAB8 (étape 3) pour
 * correspondre aux étapes 5 et 6 :
 *  - categories : name unique + description
 *  - products   : quantity renommée en stock
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->unique('name');
            $table->text('description')->nullable()->after('name');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->renameColumn('quantity', 'stock');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->renameColumn('stock', 'quantity');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropUnique(['name']);
            $table->dropColumn('description');
        });
    }
};
