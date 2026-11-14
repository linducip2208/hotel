<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_usage_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('property_id')->nullable()->constrained()->nullOnDelete();
            $t->string('feature', 60); // ai_concierge|review_reply|revenue_agent|...
            $t->string('provider', 60)->nullable();
            $t->string('model', 120)->nullable();
            $t->unsignedInteger('prompt_tokens')->default(0);
            $t->unsignedInteger('completion_tokens')->default(0);
            $t->unsignedInteger('estimated_cost_idr')->default(0);
            $t->string('status', 20)->default('ok'); // ok|blocked_budget|error
            $t->timestamps();
            $t->index(['property_id', 'feature', 'created_at']);
        });

        Schema::table('properties', function (Blueprint $t) {
            $t->unsignedInteger('ai_monthly_token_budget')->default(0); // 0 = unlimited
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $t) {
            $t->dropColumn('ai_monthly_token_budget');
        });
        Schema::dropIfExists('ai_usage_logs');
    }
};
