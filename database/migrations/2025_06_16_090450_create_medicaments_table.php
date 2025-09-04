<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('medicaments', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string("nom");
            $table->string("price1");
            $table->string("price2");
            $table->integer("quantite");
            
        });
    }

public function down(): void
{
    Schema::table('medicaments', function (Blueprint $table) {
        $table->dropColumn(['prix_vente', 'prix_achat', 'qualite']);
    });
}
};
