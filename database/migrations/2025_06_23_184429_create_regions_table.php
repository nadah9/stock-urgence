// database/migrations/xxxx_create_regions_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('regions', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('code')->unique();
            $table->string('zone'); // Nord, Sud, Est, Centre, etc.
            $table->enum('statut', ['normal', 'alerte', 'urgence'])->default('normal');
            $table->integer('total_unites')->default(0);
            $table->integer('alertes')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('regions');
    }
};
