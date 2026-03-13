<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Removed Schema::create('general_settings', ...) as per instruction to use 'settings' table directly
        DB::table('settings')->insert([
            ['group' => 'general', 'name' => 'site_name', 'payload' => json_encode('Kuza Starter Kit'), 'created_at' => now(), 'updated_at' => now()],
            ['group' => 'general', 'name' => 'support_email', 'payload' => json_encode('support@example.com'), 'created_at' => now(), 'updated_at' => now()],
            ['group' => 'general', 'name' => 'company_address', 'payload' => json_encode('123 Main St, Nairobi, Kenya'), 'created_at' => now(), 'updated_at' => now()],
            ['group' => 'general', 'name' => 'maintenance_mode', 'payload' => json_encode(false), 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('settings')->where('group', 'general')->delete();
        // Removed Schema::dropIfExists('general_settings'); as the table was not created in up()
    }
};
