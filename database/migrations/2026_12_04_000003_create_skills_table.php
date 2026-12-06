<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skills', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedTinyInteger('level')->default(0);   // 0 - 100
            $table->string('note')->default('learning');
            $table->timestamps();
        });

        // Data awal. Bisa diubah nanti lewat /admin/skills
        $now = now();
        DB::table('skills')->insert([
            ['name' => 'Python', 'level' => 10, 'note' => 'learning', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'PHP',    'level' => 10, 'note' => 'learning', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'HTML',   'level' => 10, 'note' => 'learning', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('skills');
    }
};
