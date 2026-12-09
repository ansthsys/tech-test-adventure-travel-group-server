# Penggunaan AI

Dokumen ini menjelaskan sejauh mana AI digunakan dalam pengerjaan technical test (server) ini.

## Ringkasan

| Area                                                  | Menggunakan AI? |
| ----------------------------------------------------- | --------------- |
| Desain & implementasi kode (controller, model, migration, request, seeder, route) | **Tidak**       |
| Debugging & pemecahan masalah saat membangun fitur    | **Tidak**       |
| Pengecekan koneksi FE → API setelah fitur selesai     | **Ya**          |
| Penulisan `README.md` dan `AI_USAGE.md`               | **Ya**          |
| Satu baris konfigurasi `SANCTUM_STATEFUL_DOMAINS=` di `.env.example` | **Ya**          |

## Estimasi Persentase

Dihitung dari jumlah baris yang ditambahkan (tidak termasuk file hasil generate otomatis seperti skeleton Laravel, `composer.lock`, serta migration/config bawaan Sanctum).

| Bagian                                   | Baris  | AI     |
| ---------------------------------------- | ------ | ------ |
| Kode aplikasi & konfigurasi              | ±1.000 | ±0,1% (1 baris `.env.example`) |
| Dokumentasi (`README.md`, `AI_USAGE.md`) | ±160   | 100%   |

Kedua kategori sengaja tidak digabung menjadi satu angka karena bobotnya tidak setara: kode aplikasi adalah hasil kerja inti, sedangkan dokumentasi hanya merangkum kode yang sudah ada. Seluruh porsi AI berada di dokumentasi; logika aplikasi 0% AI.

## Detail

### Kode aplikasi — tanpa AI

Seluruh kode pada commit berikut ditulis sendiri tanpa bantuan AI (tanpa code generation, autocomplete AI, maupun chat assistant):

- `4250709` — Install Sanctum dan endpoint login
- `e4f749b` — CRUD Category
- `ce55666` — CRUD Product
- `01563d7` — Refactor route ke `apiResource`
- `a855ed3` — Fitur Order (list, detail, store)

### Dokumentasi — dengan AI

`README.md` dan `AI_USAGE.md` disusun dengan bantuan Claude Code (Anthropic). AI membaca riwayat commit dan kode yang sudah ada untuk menyusun instruksi setup, daftar endpoint, dan akun admin. Isinya telah diperiksa ulang secara manual.

Saat menyusun bagian koneksi frontend, AI menemukan bahwa login dari origin `localhost:3000` ditolak Sanctum (419 CSRF) dan menyarankan `SANCTUM_STATEFUL_DOMAINS=` (kosong) di `.env.example`. Ini satu-satunya perubahan non-dokumentasi oleh AI; tidak ada file PHP yang diubah.

### Catatan: file terkait AI di repository

Repository ini berisi file seperti `CLAUDE.md`, `AGENTS.md`, `boost.json`, `opencode.json`, `.mcp.json`, serta folder `.claude/skills` dan `.agents/skills`. File-file tersebut dihasilkan otomatis oleh installer **Laravel Boost** (package `laravel/boost`) saat membuat project (commit `fd6375f`, initial commit), bukan hasil penulisan kode oleh AI, dan tidak dipakai untuk menghasilkan kode aplikasi ini.
