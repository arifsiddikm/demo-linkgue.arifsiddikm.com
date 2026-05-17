<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title')->nullable();
            $table->text('bio')->nullable();
            $table->boolean('is_published')->default(true); // DEFAULT TRUE
            $table->string('bg_color_1', 20)->default('#eff6ff');
            $table->string('bg_color_2', 20)->default('#dbeafe');
            $table->string('accent_color', 20)->default('#3b82f6');
            $table->string('card_style', 20)->default('rounded');
            $table->string('bg_image')->nullable(); // background image
            $table->boolean('show_branding')->default(true);
            $table->boolean('show_social_icons')->default(true);
            $table->unsignedBigInteger('total_views')->default(0);
            $table->unsignedBigInteger('total_clicks')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('pages'); }
};
