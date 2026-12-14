# Pratama Antri untuk Android

Aplikasi Android native publik untuk mengambil tiket antrian. Aplikasi tidak menampilkan situs web, WebView, atau dashboard operator. Pengunjung memilih lokasi pada layar; server membuat nomor tiket; aplikasi langsung mencetak struk ke printer thermal Bluetooth Classic berprotokol ESC/POS.

## Build

- Android Studio atau Gradle Wrapper
- JDK 17
- Android SDK 35

```bash
./gradlew assembleDebug
```

APK debug berada di `app/build/outputs/apk/debug/app-debug.apk`. APK debug untuk pemasangan/uji internal; rilis publik perlu signing key rilis.

## Penggunaan

1. Pair printer thermal melalui Pengaturan Bluetooth Android. Printer harus mendukung Bluetooth Classic SPP dan ESC/POS.
2. Buka **PENGATURAN API**, masukkan URL dasar server Pratama Antri (misalnya `https://antrian.example.id`), lalu tekan **SIMPAN**. URL tersimpan untuk penggunaan berikutnya. Untuk server di jaringan lokal, masukkan IP LAN server, bukan `localhost`.
3. Pilih printer di aplikasi. Jika hanya ada satu printer yang sudah dipair, aplikasi memilihnya otomatis. Pilihan disimpan untuk penggunaan berikutnya.
4. Tekan kartu lokasi. Aplikasi membuat tiket melalui API publik lalu mencetak struk secara langsung, tanpa WebView atau preview cetak. Kalau tiket tidak berhasil dibuat dari server, aplikasi tidak mengirim perintah cetak.

## API Android

- `GET /api/public/locations` mengembalikan lokasi aktif, jam buka, dan status kuota.
- `POST /api/public/locations/{location}/tickets` membuat tiket publik, membatasi laju permintaan, dan mengembalikan data struk.

API mengikuti aturan jam operasional dan kuota yang juga dipakai situs. Data tiket dan nomor antrian tetap dikelola backend Laravel.
