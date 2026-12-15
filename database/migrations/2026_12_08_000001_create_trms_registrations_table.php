<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trms_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('registration_id', 20)->unique();

            // Step 1 — Researcher
            $table->string('full_name', 150);
            $table->string('academic_rank', 10);
            $table->string('qualification', 10);
            $table->string('email', 150);
            $table->string('mobile', 40);
            $table->string('country', 3);
            $table->string('province', 10);
            $table->string('region', 100)->nullable();
            $table->string('designation', 100)->nullable();
            $table->string('department', 100);

            // Step 2 — Institution
            $table->string('institution_category', 10);
            $table->string('institution_name', 200);
            $table->string('institution_ownership', 10);
            $table->string('institution_country', 3);
            $table->string('institution_province', 10)->nullable();
            $table->string('faculty', 150)->nullable();

            // Step 3 — Research
            $table->string('proposed_title', 300);
            $table->string('revised_title', 300)->nullable();
            $table->string('approved_title', 300)->nullable();
            $table->string('title_language', 5);
            $table->string('theme', 10);
            $table->string('subtheme', 10);
            $table->string('category', 10);
            $table->unsignedTinyInteger('number_of_authors')->default(1);
            $table->text('coauthor_names')->nullable();
            $table->text('coauthor_institutions')->nullable();
            $table->string('keywords', 300);
            $table->text('rationale');

            // Step 4 — Maqasid
            $table->boolean('maqasid_din')->default(false);
            $table->boolean('maqasid_nafs')->default(false);
            $table->boolean('maqasid_aql')->default(false);
            $table->boolean('maqasid_nasl')->default(false);
            $table->boolean('maqasid_mal')->default(false);

            // Step 5 — Declaration
            $table->boolean('decl_accurate')->default(false);
            $table->boolean('decl_title')->default(false);
            $table->boolean('decl_acceptance')->default(false);
            $table->boolean('decl_revision')->default(false);
            $table->boolean('decl_consent')->default(false);

            // Review workflow
            $table->string('review_status', 30)->default('Submitted');
            $table->foreignId('assigned_reviewer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('committee_comments')->nullable();
            $table->text('message_to_researcher')->nullable();
            $table->date('decision_date')->nullable();
            $table->string('approval_reference', 50)->nullable();
            $table->string('manuscript_status', 30)->default('Awaiting Manuscript');
            $table->date('manuscript_received_date')->nullable();

            // Metadata
            $table->string('interface_language', 5)->default('en');
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index('review_status');
            $table->index('province');
            $table->index('academic_rank');
            $table->index('theme');
            $table->index('institution_category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trms_registrations');
    }
};