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
        Schema::create('consultants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('level_id')->nullable()->constrained('consultant_levels')->onDelete('set null');
            $table->string('national_code')->nullable();
            $table->string('bank_account_number')->nullable();
            $table->year('experience_year')->nullable();
            $table->year('cooperation_year')->nullable();
            $table->enum('admission_field', collect(\App\Enums\User\EducationalField::cases())->pluck('value')->toArray())->nullable();
            $table->string('personal_field')->nullable();
            $table->year('admission_year')->nullable();
            $table->integer('national_rank')->nullable();
            $table->integer('regional_rank')->nullable();
            $table->string('university')->nullable();
            $table->json('sample_plans')->nullable();
            $table->json('consultation_skills')->nullable();
            $table->json('personality_traits')->nullable();
            $table->integer('capacity')->default(10);
            $table->text('bio')->nullable();
            $table->text('ai_analysis')->nullable();
            $table->text('about')->nullable();
            $table->enum('profile_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->unique('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultants');
    }
};
