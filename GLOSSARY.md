# Aplikasi MUA

Aplikasi untuk mengelola usaha jasa rias (MUA), dari menerima Booking, mencatat Pembayaran dan Pengeluaran, sampai laporan pemasukan dan laba.

## Language

### Orang

**Pemilik**:
MUA pemilik usaha, satu-satunya orang yang memakai aplikasi.
_Avoid_: Admin, user, MUA

**Klien**:
Orang yang memesan jasa rias lewat sebuah **Booking**. Klien tidak memakai aplikasi.
_Avoid_: Customer, pelanggan, pembeli

### Pekerjaan

**Layanan**:
Jenis jasa rias dalam daftar harga **Pemilik**, dengan harga standar, misalnya rias akad, rias wisuda, atau hijab do.
_Avoid_: Produk, item, paket

**Booking**:
Pesanan satu **Klien** untuk satu acara pada tanggal tertentu, berisi satu atau lebih **Layanan** beserta jumlah orangnya. Harga dan biaya transport bisa disesuaikan per Booking.
_Avoid_: Order, pesanan, job, jadwal

**Status Acara**:
Tahap sebuah **Booking**: Tentatif (tanggal belum terkunci), Terkonfirmasi (**DP** sudah dibayar), Selesai (acara sudah dikerjakan), atau Batal.
_Avoid_: Status booking, status order

**Waktu Sibuk**:
Rentang waktu sebuah **Booking** dari jam berangkat (jam mulai rias dikurangi lama perjalanan ke lokasi) sampai jam siap.
_Avoid_: Durasi, slot, blok waktu

**Bentrok**:
Keadaan dua **Booking** yang **Waktu Sibuk**-nya tumpang tindih. Beberapa Booking di satu tanggal boleh, selama tidak Bentrok.
_Avoid_: Double booking, tabrakan, penuh

**Pindah Jadwal**:
Perubahan tanggal acara sebuah **Booking** atas permintaan **Klien**, dengan **DP** tetap berlaku, ke tanggal yang tidak **Bentrok**. Kalau tidak ada tanggal pengganti, Booking menjadi Batal lewat **Pembatalan**.
_Avoid_: Reschedule, ganti tanggal, undur

**Pembatalan**:
Berakhirnya **Booking** dengan Status Acara Batal, karena diminta **Klien** atau gagal **Pindah Jadwal**. **DP** hangus dan tetap menjadi pemasukan; Pembayaran di atas DP dikembalikan lewat **Pengembalian Dana**.
_Avoid_: Cancel, batal booking

### Uang

**Pembayaran**:
Uang yang diterima dari **Klien** untuk sebuah **Booking**, dicatat manual oleh **Pemilik**. Satu Booking bisa punya beberapa Pembayaran.
_Avoid_: Transaksi, setoran

**DP**:
**Pembayaran** pertama sebuah **Booking**, minimal 50% dari total, dibayar sekaligus untuk mengunci tanggal acara.
_Avoid_: Uang muka, down payment, tanda jadi

**Pelunasan**:
**Pembayaran** sisa tagihan **Booking** setelah **DP**, jatuh tempo H-1 sebelum acara, atau di hari Booking dibuat kalau H-1 sudah lewat.
_Avoid_: Pembayaran akhir, sisa bayar

**Status Bayar**:
Posisi pembayaran sebuah **Booking**, dihitung dari **Pembayaran**-nya: Belum Bayar, Sudah DP, atau Lunas.
_Avoid_: Status pembayaran, payment status

**Invoice**:
Tagihan untuk satu **Booking** yang dikirim ke **Klien**, menunjukkan rincian **Layanan**, total, yang sudah dibayar, sisa tagihan, dan jatuh tempo **Pelunasan**. Satu Booking punya tepat satu Invoice.
_Avoid_: Tagihan, nota, kwitansi, bill

**Pengembalian Dana**:
Uang yang dikembalikan **Pemilik** ke **Klien** saat **Pembatalan**, sebesar **Pembayaran** yang melebihi **DP**.
_Avoid_: Refund, retur

**Pengeluaran**:
Uang yang dikeluarkan **Pemilik** untuk usaha, dikelompokkan per **Kategori Pengeluaran**, opsional terkait ke satu **Booking**.
_Avoid_: Biaya, modal, expense

**Kategori Pengeluaran**:
Kelompok **Pengeluaran** yang diatur **Pemilik**, awalnya Kosmetik, Transport, Asisten, Peralatan, dan Lainnya.
_Avoid_: Jenis biaya, pos

**Laba**:
Total **Pembayaran** dikurangi **Pengembalian Dana** dan **Pengeluaran** dalam suatu periode, dihitung menurut tanggal uang diterima atau dikeluarkan.
_Avoid_: Profit, keuntungan, untung
