<?php
use Illuminate\Database\Migrations\Migration;
return new class extends Migration
{
    public function up(): void
    {
        $p = env('ADMIN_PASSWORD');
        if (! $p) {
            throw new \RuntimeException('ADMIN_PASSWORD belum diisi di Railway');
        }
        \App\Models\User::updateOrCreate(
            ['email' => 'admin@laundry.test'],
            ['name' => 'Admin', 'password' => bcrypt($p)]
        );
    }
    public function down(): void {}
};
