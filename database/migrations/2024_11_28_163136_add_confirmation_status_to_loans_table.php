<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('loans', function (Blueprint $table) {
        $table->enum('confirmation_status', ['pending', 'accepted', 'rejected'])->default('pending');
    });
}

public function down()
{
    Schema::table('loans', function (Blueprint $table) {
        $table->dropColumn('confirmation_status');
    });
}

};
