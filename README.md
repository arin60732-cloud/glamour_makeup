Arina Ifati - 101230020
# Glamour Makeup

[![CI/CD Test](https://github.com/arin60732-cloud/glamour_makeup/actions/workflows/test.yml/badge.svg)](https://github.com/arin60732-cloud/glamour_makeup/actions/workflows/test.yml)

Website booking MUA (Makeup Artist) — built with PHP + MySQL (XAMPP).

---

## GitHub Actions — CI/CD Pipeline

Setiap push ke branch `main` otomatis menjalankan pipeline berikut:

### 1. PHPUnit Tests
- Check syntax semua file PHP
- Jalankan test suite di `tests/`
- Validasi `composer.json`

### 2. Hasil Test
- ✅ Hijau — semua test lolos
- ❌ Merah — ada test gagal → klik badge atau buka **Actions** tab di GitHub

### 3. Jika Gagal
1. Buka tab **Actions** → klik workflow run yang gagal
2. Klik job **PHPUnit Tests** → buka step yang error
3. Baca log untuk lihat error
4. Perbaiki kode di localhost
5. Test lokal: `C:\xampp\php\php vendor/bin/phpunit`
6. Commit & push ulang — pipeline jalan otomatis

---

## Testing Lokal (XAMPP)

```bash
# Install dependensi (pertama kali)
cd C:\xampp\htdocs\glamour_makeup
C:\xampp\php\php composer.phar install

# Jalankan semua test
C:\xampp\php\php vendor/bin/phpunit
```

---

## Struktur Direktori

```
├── .github/workflows/test.yml   # CI/CD config
├── tests/                        # PHPUnit test files
│   ├── SyntaxTest.php            # Test syntax PHP
│   └── BookingApiTest.php        # Test booking API
├── api/                          # JSON API endpoints
├── admin/                        # Admin panel
├── config/                       # Database config
└── AGENT.py                      # AI Development Workflow Rules
```

---

## Aturan untuk AI

Baca `AGENT.py` — semua model AI WAJIB mengikuti workflow rules yang tercantum di dalamnya sebelum melakukan perubahan kode.
