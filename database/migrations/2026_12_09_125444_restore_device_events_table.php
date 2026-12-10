
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_events', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kiosk_device_id')
                ->nullable()
                ->constrained('kiosk_devices')
                ->nullOnDelete();

            $table->string('event_type', 60);
            $table->string('severity', 20)->default('info');
            $table->string('message', 255);

            $table->json('details')->nullable();
            $table->timestamp('occurred_at');

            $table->foreignId('acknowledged_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('acknowledged_at')->nullable();

            $table->timestamps();

            $table->index(['event_type', 'occurred_at']);
            $table->index(['severity', 'occurred_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_events');
    }
};
