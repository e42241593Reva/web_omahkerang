<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('menus', function (Blueprint $table) {
            // Menambahkan kolom 'rating' setelah kolom 'harga'
            // Tipe double(2, 1) artinya bisa menampung angka sampai 9.9 (total 2 digit, 1 di belakang koma)
            // Kita kasih default 5.0 untuk menu yang sudah ada sebelumnya.
            $table->double('rating', 2, 1)->after('harga')->default(5.0);
        });
    }

    public function down()
    {
        Schema::table('menus', function (Blueprint $table) {
            // Jaga-jaga kalau mau rollback (hapus kolom)
            $table->dropColumn('rating');
        });
    }
};