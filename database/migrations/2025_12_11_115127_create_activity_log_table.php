<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_log', function (Blueprint $table) {
            $table->id();

            $table->string('log_name')->nullable();
            $table->text('description');
            $table->string('subject_type')->nullable();
            $table->string('event')->nullable();

            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('causer_type')->nullable();
            $table->unsignedBigInteger('causer_id')->nullable();

            $table->json('properties')->nullable();
            $table->char('batch_uuid', 36)->nullable();

            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });

        // JSON validity check constraint
        DB::statement('ALTER TABLE activity_log ADD CONSTRAINT chk_properties_json CHECK (json_valid(`properties`))');
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_log');
    }
};
