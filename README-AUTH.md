# Tugas Pertemuan 10–11: Autentikasi Berbasis Session (CodeIgniter 3)

Source dasar: `dashboard-mahasiswa-ci3`. Ditambahkan alur autentikasi dengan session:
**login, register, dashboard (terproteksi), logout, forgot password, reset password.**

## Cara menjalankan
1. Letakkan folder ini di `htdocs` (XAMPP) / `www` (Laragon).
2. Import `database/db_ci3_auth.sql` lewat phpMyAdmin (membuat DB `db_ci3_auth` + tabel `users`).
3. Sesuaikan `application/config/database.php` bila user/password MySQL berbeda.
4. Pastikan folder `application/cache/sessions/` bisa ditulis (writable).
5. Buka `http://localhost/<nama-folder>/index.php/register`.
   (URL tanpa `index.php`: aktifkan mod_rewrite lalu set `$config['index_page'] = '';`.)

## Alur & route
| Fitur | URL | Method di `Auth.php` |
|---|---|---|
| Register | `/register` | `register()` |
| Login | `/login` | `login()` |
| Dashboard | `/dashboard` | `Dashboard::index()` (butuh login) |
| Logout | `/logout` | `logout()` → `sess_destroy()` |
| Forgot password | `/forgot-password` | `forgot_password()` |
| Reset password | `/reset-password/{token}` | `reset_password($token)` |

```
register ─► login ─► dashboard ─► logout ─► login
               ▲
forgot-password ─► reset-password/{token} ─┘
```

## File yang ditambah / diubah
- **Baru:** `controllers/Auth.php`, `models/User_model.php`, `core/MY_Controller.php` (`Auth_Controller`),
  `views/auth/{login,register,forgot_password,reset_password}.php`,
  `views/templates/{auth_header,auth_footer,flash_alert}.php`, `database/db_ci3_auth.sql`
- **Diubah:** `config/{config,autoload,routes,database}.php`; `Dashboard`, `Mahasiswa`, `Profil`
  kini `extends Auth_Controller` (cek session di constructor); `navbar.php` (nama/email dari session + Logout);
  `dashboard/index.php` (flashdata + sapaan); form lama diberi token CSRF; `custom.css` (gaya halaman auth).

## Poin keamanan yang diterapkan
- Password disimpan dengan `password_hash()` dan dicek dengan `password_verify()`.
- Session hanya berisi `user_id`, `user_name`, `user_email`, `is_logged_in` (tanpa password).
- `sess_regenerate(TRUE)` setelah login (anti session fixation).
- Halaman terlindungi di constructor + header `no-store` (tombol Back setelah logout tidak menampilkan cache).
- CSRF protection aktif; semua query lewat Query Builder (aman dari SQL injection); output di-escape `html_escape()`.
- Token reset: `bin2hex(random_bytes(32))`, kedaluwarsa 1 jam, dihapus setelah dipakai.

## Catatan
- Link reset password ditampilkan lewat flashdata (simulasi, tanpa kirim email), sesuai modul praktikum.
- Pesan "Email tidak terdaftar!" mengikuti modul; di aplikasi nyata sebaiknya dibuat generik agar email tidak bisa ditebak.

## Checklist pengujian (sesuai modul)
1. Register → redirect ke login + pesan sukses; kolom `password` di DB berisi hash.
2. Register email sama → "Email sudah terdaftar!"; konfirmasi password beda → error validasi.
3. Login salah → "Email atau password salah!"; login benar → dashboard menampilkan nama dari session.
4. `/dashboard` tanpa login → diarahkan ke `/login`.
5. Logout → `/login`; `/dashboard` & tombol Back tidak membuka halaman terlindungi.
6. Forgot password → link reset muncul; token (64 karakter) tersimpan dengan kedaluwarsa 1 jam.
7. Reset password → token dihapus dari DB; link tidak bisa dipakai ulang.
8. Login dengan password lama ditolak, password baru berhasil.
