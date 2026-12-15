<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('apis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->string('category')->default('REST');
            $table->string('base_url')->nullable();
            $table->string('lifecycle_status')->default('active'); // draft, active, deprecated, archived
            $table->text('description')->nullable();
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['workspace_id', 'slug']);
            $table->index(['workspace_id', 'lifecycle_status']);
            $table->index(['workspace_id', 'category']);
        });

        Schema::create('endpoints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->foreignId('api_id')->constrained('apis')->cascadeOnDelete();
            $table->string('method', 16)->default('GET');
            $table->string('path');
            $table->string('summary');
            $table->text('description')->nullable();
            $table->string('auth_type')->default('bearer'); // none, api_key, bearer, oauth2, basic
            $table->longText('request_example')->nullable();
            $table->longText('response_example')->nullable();
            $table->boolean('is_deprecated')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['workspace_id', 'api_id']);
            $table->index(['api_id', 'method']);
        });

        Schema::create('endpoint_parameters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('endpoint_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('in', 20)->default('query'); // query, path, header, body
            $table->string('type', 40)->default('string');
            $table->boolean('required')->default(false);
            $table->string('description')->nullable();
            $table->string('example')->nullable();
            $table->timestamps();

            $table->index('endpoint_id');
        });

        Schema::create('auth_configs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->foreignId('api_id')->constrained('apis')->cascadeOnDelete();
            $table->string('name');
            $table->string('auth_type')->default('bearer');
            $table->string('secret_reference')->nullable();
            $table->text('encrypted_value')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['workspace_id', 'api_id']);
        });

        Schema::create('api_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->foreignId('api_id')->constrained('apis')->cascadeOnDelete();
            $table->string('version_number');
            $table->string('status')->default('draft'); // draft, active, deprecated, retired
            $table->text('release_notes')->nullable();
            $table->text('compatibility_notes')->nullable();
            $table->timestamp('released_at')->nullable();
            $table->timestamp('deprecated_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['api_id', 'version_number']);
            $table->index(['workspace_id', 'status']);
        });

        Schema::create('spec_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->foreignId('api_id')->constrained('apis')->cascadeOnDelete();
            $table->foreignId('api_version_id')->nullable()->constrained('api_versions')->nullOnDelete();
            $table->string('original_name');
            $table->string('storage_path');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('size_bytes')->default(0);
            $table->string('format', 16); // json, yaml, pdf, md
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['workspace_id', 'api_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spec_files');
        Schema::dropIfExists('api_versions');
        Schema::dropIfExists('auth_configs');
        Schema::dropIfExists('endpoint_parameters');
        Schema::dropIfExists('endpoints');
        Schema::dropIfExists('apis');
    }
};
