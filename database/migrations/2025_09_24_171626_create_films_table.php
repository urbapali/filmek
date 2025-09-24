<?php

use App\Models\Film;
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
        Schema::create('films', function (Blueprint $table) {
            $table->id();
            $table->string("title", 50);
            $table->longText("description");
            $table->timestamps();
        });

        Film::create([
            "title" => "Harry Potter",
            "description" => "Nagyon hosszu lirasa a filmnek"
        ]);

        Film::create([
            "title" => "A fantasztikus 4-es",
            "description" => "Leirasa a fantasztikus 4es filmnek :)"
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('films');
    }
};
