
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitor_passes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('visitor_id')
                ->constrained('visitors')
                ->cascadeOnDelete();

            $table->char('token_hash', 64)->unique();

            $table->timestamp('valid_from');
            $table->timestamp('expires_at');

            $table->string('status', 30)->default('active');

            $table->timestamp('issued_at');
            $table->timestamp('revoked_at')->nullable();

            $table->timestamps();

            $table->index(['visitor_id', 'status']);
            $table->index('expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitor_passes');
    }
};
