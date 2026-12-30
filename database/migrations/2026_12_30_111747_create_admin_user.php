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
        if ($p = env('ADMIN_PASSWORD')) {
            \App\Models\User::firstOrCreate(
                ['email' => 'admin@laundry.test'],
                ['name' => 'Admin', 'password' => bcrypt($p)]
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_user');
    }
};
