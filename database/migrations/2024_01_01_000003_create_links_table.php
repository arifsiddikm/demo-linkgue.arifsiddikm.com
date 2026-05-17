<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('url', 500);
            $table->string('icon', 100)->nullable();
            $table->string('icon_bg', 20)->default('#eff6ff');
            $table->string('icon_color', 20)->default('#3b82f6');
            $table->string('link_image')->nullable(); // custom image for link card
            $table->string('hover_animation', 30)->default('none'); // animate.css class
            $table->boolean('is_active')->default(true);
            $table->boolean('is_social')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->unsignedBigInteger('total_clicks')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('links'); }
};
