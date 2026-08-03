<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("settings", function (Blueprint $table) {
            $table->id();
            $table->string("company_name")->nullable();
            $table->string("company_address")->nullable();
            $table->string("company_phone")->nullable();
            $table->string("company_email")->nullable();
            $table->string("social_whatsapp")->nullable();
            $table->string("social_instagram")->nullable();
            $table->string("social_facebook")->nullable();
            $table->string("logo_path")->nullable();
            $table->string("favicon_path")->nullable();
            $table->string("color_primary")->default("#00FF00"); // default green
            $table->string("color_secondary")->default("#008000"); // default dark green
            $table->string("seo_title")->nullable();
            $table->text("seo_description")->nullable();
            $table->string("seo_keywords")->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("settings");
    }
};
