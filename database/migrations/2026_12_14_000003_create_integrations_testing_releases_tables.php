<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('integration_projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('objective')->nullable();
            $table->string('priority')->default('medium'); // low, medium, high, critical
            $table->string('status')->default('planning'); // planning, active, completed, on_hold
            $table->date('target_date')->nullable();
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['workspace_id', 'status']);
        });

        Schema::create('api_integration_project', function (Blueprint $table) {
            $table->foreignId('integration_project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('api_id')->constrained('apis')->cascadeOnDelete();
            $table->primary(['integration_project_id', 'api_id'], 'api_int_proj_primary');
        });

        Schema::create('integration_project_user', function (Blueprint $table) {
            $table->foreignId('integration_project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->primary(['integration_project_id', 'user_id'], 'int_proj_user_primary');
        });

        Schema::create('integration_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->foreignId('integration_project_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('status')->default('todo'); // todo, in_progress, review, done
            $table->string('priority')->default('medium');
            $table->foreignId('assignee_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('due_date')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['workspace_id', 'status']);
            $table->index('integration_project_id');
        });

        Schema::create('test_cases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->foreignId('api_id')->constrained('apis')->cascadeOnDelete();
            $table->foreignId('endpoint_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('integration_project_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->text('preconditions')->nullable();
            $table->text('steps')->nullable();
            $table->text('expected_result')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['workspace_id', 'api_id']);
        });

        Schema::create('test_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->foreignId('test_case_id')->constrained()->cascadeOnDelete();
            $table->foreignId('environment_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('api_version_id')->nullable()->constrained('api_versions')->nullOnDelete();
            $table->string('status')->default('pass'); // pass, fail, blocked, skipped
            $table->text('notes')->nullable();
            $table->foreignId('executed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('executed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['workspace_id', 'status']);
            $table->index('test_case_id');
        });

        Schema::create('issues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->foreignId('api_id')->nullable()->constrained('apis')->nullOnDelete();
            $table->foreignId('integration_project_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('test_result_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('severity')->default('medium'); // low, medium, high, critical
            $table->string('status')->default('open'); // open, in_progress, resolved, closed
            $table->foreignId('reported_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['workspace_id', 'status']);
            $table->index(['workspace_id', 'severity']);
        });

        Schema::create('releases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->foreignId('api_id')->constrained('apis')->cascadeOnDelete();
            $table->foreignId('api_version_id')->constrained('api_versions')->cascadeOnDelete();
            $table->string('title');
            $table->json('readiness_checklist')->nullable();
            $table->string('status')->default('pending_review'); // pending_review, approved, rejected, released
            $table->text('notes')->nullable();
            $table->text('review_comment')->nullable();
            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('release_date')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['workspace_id', 'status']);
        });

        Schema::create('change_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->foreignId('api_id')->nullable()->constrained('apis')->nullOnDelete();
            $table->foreignId('api_version_id')->nullable()->constrained('api_versions')->nullOnDelete();
            $table->foreignId('release_id')->nullable()->constrained()->nullOnDelete();
            $table->string('change_type')->default('updated'); // added, changed, deprecated, removed, fixed
            $table->string('summary');
            $table->text('details')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['workspace_id', 'api_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('change_logs');
        Schema::dropIfExists('releases');
        Schema::dropIfExists('issues');
        Schema::dropIfExists('test_results');
        Schema::dropIfExists('test_cases');
        Schema::dropIfExists('integration_tasks');
        Schema::dropIfExists('integration_project_user');
        Schema::dropIfExists('api_integration_project');
        Schema::dropIfExists('integration_projects');
    }
};
