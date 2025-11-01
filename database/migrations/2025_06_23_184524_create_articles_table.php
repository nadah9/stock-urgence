// database/migrations/xxxx_create_articles_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('code_article')->unique();
            $table->foreignId('categorie_id')->constrained('categories');
            $table->foreignId('region_id')->constrained('regions');
            $table->integer('quantite_disponible')->default(0);
            $table->integer('seuil_minimum')->default(10);
            $table->integer('mouvement_stock')->default(0);
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->enum('statut', ['normal', 'faible', 'critique'])->default('normal');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('articles');
    }
};
