<?php

use App\Enum\BlogStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rules\Enum;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique(); // URL ke liye (e.g. my-first-blog)
            $table->longText('description');
            $table->string('image')->nullable();
            // Status handling (Industry Standard)
            $table->string('status')->default(BlogStatus::DRAFT->value);
            // SEO Meta Tags (As we discussed for WebNestix)
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();

            // JSON Column (Agar aap extra settings save karna chahte hain)
            $table->json('settings')->nullable();

            $table->timestamps();
            $table->softDeletes(); // Data accidently delete hone se bachane ke liye
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};
