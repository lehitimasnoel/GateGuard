
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kiosk_devices', function (Blueprint $table) {
            $table->id();

            $table->string('device_code', 50)->unique();
            $table->string('device_name', 100);
            $table->string('location', 150);
            $table->char('credential_hash', 64)->unique();

            $table->string('status', 30)->default('active');
            $table->string('firmware_version', 50)->nullable();
            $table->timestamp('last_seen_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kiosk_devices');
    }
};
