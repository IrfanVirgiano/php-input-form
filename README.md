# Input Form using PHP — OOP

Project tugas PBO Universitas Brawijaya.

## Struktur File

```
project/
├── index.php     # Tampilan form & logika utama
├── Person.php    # Class Person (OOP)
└── README.md
```

## Fitur

- Form input: Firstname, Lastname, Phone Number, Address
- Pemrosesan data menggunakan **class `Person`** (OOP)
- Validasi input server-side
- Menampilkan hasil input di bawah form setelah submit
- Sanitasi data dengan `htmlspecialchars`
- Tombol **Reset** untuk mengosongkan form

## Cara Menjalankan

1. Pastikan PHP sudah terinstall (versi 8.0+)
2. Clone repository ini
3. Jalankan dengan PHP built-in server:

```bash
cd project
php -S localhost:8000
```

4. Buka browser dan akses `http://localhost:8000`

## Konsep OOP yang Digunakan

| Konsep        | Implementasi                              |
|---------------|-------------------------------------------|
| Class         | `class Person`                            |
| Constructor   | `__construct()` untuk inisiasi properti   |
| Encapsulation | Properti `private`, akses via getter      |
| Method        | `getFullname()`, `isValid()`, `sanitize()`|

## GitHub Workflow

```bash
git init
git add .
git commit -m "Initial commit: PHP Input Form with OOP"
git remote add origin <URL_REPO>
git push -u origin main
```
