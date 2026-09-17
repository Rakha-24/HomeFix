<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_requests', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('email');
            $table->string('phone');
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->string('service_type')->nullable();
            $table->date('preferred_date')->nullable();
            $table->string('preferred_time')->nullable();
            $table->string('service_area')->nullable();
            $table->text('address');
            $table->text('details')->nullable();
            $table->string('attachment_path')->nullable();
            $table->string('status')->default('new')->index();
            $table->timestamps();
        });

        DB::statement(
            'ALTER TABLE service_requests ADD CONSTRAINT service_requests_status_check '
            ."CHECK (status IN ('new', 'contacted', 'in_progress', 'completed', 'cancelled'))"
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('service_requests');
    }
};
