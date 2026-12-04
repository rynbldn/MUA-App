<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturan_usaha', function (Blueprint $table) {
            $table->id();
            $table->string('nama_usaha')->default('MUA');
            $table->string('no_wa')->nullable();
            $table->text('alamat')->nullable();
            $table->text('rekening')->nullable();
            $table->string('logo')->nullable();
            $table->timestamps();
        });

        Schema::create('klien', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('no_wa');
            $table->text('alamat')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('layanan', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->unsignedBigInteger('harga');
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('booking', function (Blueprint $table) {
            $table->id();
            $table->foreignId('klien_id')->constrained('klien')->restrictOnDelete();
            $table->string('nomor_invoice')->unique();
            $table->string('token_invoice', 40)->unique();
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_siap');
            $table->unsignedInteger('lama_perjalanan_menit')->default(0);
            $table->text('lokasi');
            $table->unsignedBigInteger('biaya_transport')->default(0);
            $table->unsignedBigInteger('diskon')->default(0);
            $table->text('catatan')->nullable();
            $table->date('dibatalkan_pada')->nullable();
            $table->string('alasan_batal')->nullable();
            $table->timestamps();
            $table->index('tanggal');
        });

        Schema::create('booking_layanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('booking')->cascadeOnDelete();
            $table->foreignId('layanan_id')->nullable()->constrained('layanan')->nullOnDelete();
            $table->string('nama_layanan');
            $table->unsignedBigInteger('harga');
            $table->unsignedInteger('jumlah_orang')->default(1);
            $table->timestamps();
        });

        Schema::create('pindah_jadwal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('booking')->cascadeOnDelete();
            $table->date('tanggal_lama');
            $table->time('jam_mulai_lama');
            $table->time('jam_siap_lama');
            $table->date('tanggal_baru');
            $table->time('jam_mulai_baru');
            $table->time('jam_siap_baru');
            $table->timestamps();
        });

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('booking')->restrictOnDelete();
            $table->date('tanggal');
            $table->unsignedBigInteger('nominal');
            $table->string('metode');
            $table->string('bukti')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->index('tanggal');
        });

        Schema::create('pengembalian_dana', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('booking')->restrictOnDelete();
            $table->date('tanggal');
            $table->unsignedBigInteger('nominal');
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->index('tanggal');
        });

        Schema::create('kategori_pengeluaran', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->timestamps();
        });

        DB::table('kategori_pengeluaran')->insert(array_map(
            fn (string $nama) => ['nama' => $nama, 'created_at' => now(), 'updated_at' => now()],
            ['Kosmetik', 'Transport', 'Asisten', 'Peralatan', 'Lainnya'],
        ));

        Schema::create('pengeluaran', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->foreignId('kategori_pengeluaran_id')->constrained('kategori_pengeluaran')->restrictOnDelete();
            $table->unsignedBigInteger('nominal');
            $table->text('catatan')->nullable();
            $table->foreignId('booking_id')->nullable()->constrained('booking')->nullOnDelete();
            $table->timestamps();
            $table->index('tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengeluaran');
        Schema::dropIfExists('kategori_pengeluaran');
        Schema::dropIfExists('pengembalian_dana');
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('pindah_jadwal');
        Schema::dropIfExists('booking_layanan');
        Schema::dropIfExists('booking');
        Schema::dropIfExists('layanan');
        Schema::dropIfExists('klien');
        Schema::dropIfExists('pengaturan_usaha');
    }
};
