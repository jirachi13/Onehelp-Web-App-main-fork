<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('events', function (Blueprint $table) {
            $table->id('event_id');
            
            // Make organization optional for now (safe for seeding)
            $table->foreignId('organization_id')
                ->nullable()
                ->constrained('organizations', 'organization_id')
                ->onDelete('cascade');
            
            $table->string('event_name');
            $table->string('short_description', 255)->nullable(); // 👈 for event card preview
            $table->longText('description')->nullable();          // 👈 full details
            $table->string('category')->nullable();
            $table->date('event_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('location');
            $table->integer('max_volunteers')->nullable();
            $table->integer('registered_count')->default(0);
            $table->string('status')->default('open');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('events');
    }
};
