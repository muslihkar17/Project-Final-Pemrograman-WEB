<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('title'); // Judul buku
            $table->string('author'); // Penulis
            $table->string('publisher'); // Penerbit
            $table->integer('year'); // Tahun terbit
            $table->string('category');
            $table->integer('quantity')->default(0); // Jumlah buku tersedia
            $table->timestamps(); // created_at dan updated_at
        });
    }
    public function down()
    {
        Schema::dropIfExists('books');
    }
};
