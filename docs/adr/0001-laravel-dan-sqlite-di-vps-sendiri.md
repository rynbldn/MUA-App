# Laravel 13 dan SQLite di satu VPS sendiri

Aplikasi dibangun dengan Laravel 13 (PHP) dan database SQLite, berjalan di satu VPS khusus milik sendiri. Aplikasi ini dipakai satu orang dan isinya form, data, Invoice PDF, ekspor Excel, dan backup terjadwal, yang hampir semuanya sudah tersedia siap pakai di Laravel. SQLite cukup untuk satu pengguna, dan backup-nya hanya menyalin satu file.

## Considered Options

- **Rust (Axum)**: paling ringan dan cepat, tapi login, PDF, Excel, dan backup harus dirakit sendiri. Waktu membangunnya kira-kira 2–3× lebih lama, dan programmer Rust sulit dicari di Indonesia.
- **Bun (TypeScript)**: sempat dipakai untuk struktur awal, tapi kebutuhan yang sama juga harus dirakit dari banyak library terpisah.
- **PostgreSQL atau MySQL**: perlu server database terpisah untuk diurus dan di-backup, tanpa manfaat berarti untuk satu pengguna.

## Consequences

- Kalau nanti ada banyak pengguna yang menulis data bersamaan, misalnya aplikasi dibuka untuk tim, SQLite perlu ditinjau ulang.
- Aset frontend tetap dijalankan dengan `bun`, bukan `npm`, sesuai aturan di CLAUDE.md.
