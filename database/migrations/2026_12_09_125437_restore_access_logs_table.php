
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('access_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('visitor_id')
                ->nullable()
                ->constrained('visitors')
                ->nullOnDelete();

            $table->foreignId('visitor_pass_id')
                ->nullable()
                ->constrained('visitor_passes')
                ->nullOnDelete();

            $table->foreignId('kiosk_device_id')
                ->nullable()
                ->constrained('kiosk_devices')
                ->nullOnDelete();

            $table->foreignId('processed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('event_type', 30);
            $table->string('result', 30);
            $table->string('reason', 255)->nullable();

            $table->timestamp('scanned_at');
            $table->string('source', 30)->default('kiosk');
            $table->string('ip_address', 45)->nullable();

            $table->timestamps();

            $table->index(['event_type', 'scanned_at']);
            $table->index(['result', 'scanned_at']);
            $table->index(['visitor_id', 'scanned_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('access_logs');
    }
};
