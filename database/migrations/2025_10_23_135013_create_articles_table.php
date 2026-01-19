<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('designation');
            $table->string('reference')->unique();
            $table->text('description')->nullable();
            $table->float('prix');
            $table->integer('qte_stock')->default(0);
            $table->string('slug');
            $table->foreignId('categorie_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }
    
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};