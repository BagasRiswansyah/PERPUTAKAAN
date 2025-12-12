<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('bukus', function (Blueprint $table) {
            if (!Schema::hasColumn('bukus', 'isbn')) {
                $table->string('isbn')->nullable();
            }
            if (!Schema::hasColumn('bukus', 'deskripsi')) {
                $table->text('deskripsi')->nullable();
            }
            if (!Schema::hasColumn('bukus', 'sinopsis')) {
                $table->text('sinopsis')->nullable();
            }
            if (!Schema::hasColumn('bukus', 'jenis_buku')) {
                $table->string('jenis_buku')->nullable();
            }
            if (!Schema::hasColumn('bukus', 'jumlah_tersedia')) {
                $table->integer('jumlah_tersedia')->nullable();
            }
            if (!Schema::hasColumn('bukus', 'cover')) {
                $table->string('cover')->nullable();
            }
            if (!Schema::hasColumn('bukus', 'file_pdf')) {
                $table->string('file_pdf')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('bukus', function (Blueprint $table) {
            $table->dropColumn(['isbn', 'deskripsi', 'sinopsis', 'jenis_buku', 'jumlah_tersedia', 'cover', 'file_pdf']);
        });
    }
};
