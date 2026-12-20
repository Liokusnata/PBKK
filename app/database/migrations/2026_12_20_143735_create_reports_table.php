<?php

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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('external_id')->nullable()->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('related_report_id')->nullable();
            $table->string('title');
            $table->text('description');
            $table->string('address');
            $table->string('zipcode', 20)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('issue_type', 100);
            $table->string('status', 30)->default('New');
            $table->string('priority', 20)->default('Medium');
            $table->string('origin', 50)->nullable();
            $table->integer('case_age_days')->default(0);
            $table->timestamp('date_requested')->nullable();
            $table->timestamp('date_closed')->nullable();
            $table->timestamps();
            $table->index(['status', 'issue_type']);
            $table->foreign('related_report_id')->references('id')->on('reports')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
