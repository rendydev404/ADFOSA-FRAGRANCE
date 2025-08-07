<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('banners', function (Blueprint $table) {
            $table->index('position');
            $table->index('is_active');
            $table->index(['start_date', 'end_date']);
        });
    }

    public function down()
    {
        Schema::table('banners', function (Blueprint $table) {
            $table->dropIndex(['position']);
            $table->dropIndex(['is_active']);
            $table->dropIndex(['start_date', 'end_date']);
        });
    }
};
