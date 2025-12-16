<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('sewas', function (Blueprint $table) {
            if (!Schema::hasColumn('sewas', 'no_pesanan')) {
                $table->string('no_pesanan')->unique()->after('id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('sewas', function (Blueprint $table) {
            if (Schema::hasColumn('sewas', 'no_pesanan')) {
                $table->dropColumn('no_pesanan');
            }
        });
    }
};
