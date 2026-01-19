<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Article;
use App\Models\Pack;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('packs', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->float('prix');
            $table->string('slug');
            $table->timestamps();
        });

        Schema::create('article_pack', function (Blueprint $table) {
            $table->foreignIdFor(Article::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Pack::class)->constrained()->cascadeOnDelete();
            $table->primary(['article_id', 'pack_id']);
            $table->timestamps();
        });
    }
    
    public function down(): void
    {
        Schema::dropIfExists('article_pack');
        Schema::dropIfExists('packs');
    }
};