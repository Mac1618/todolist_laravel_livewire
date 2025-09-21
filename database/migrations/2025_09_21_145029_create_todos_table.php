<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('todos', function (Blueprint $table) {
            $table->id();
            // relationship
            $table->foreignIdFor(App\Models\User::class)->nullable()->constrained()->nullOnDelete();

            // todo fields
            $table->string('title');
            $table->text('description')->nullable();
            $table->boolean('is_completed')->   default(false);
            $table->dateTime('due_date')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('todos');
    }
};
