# Audit 23 Oktober 2026 — isolasi dasbor di hosting

## Cakupan

Permintaan dasbor di server hosting gagal pada `select @@transaction_isolation`. Basis hosting tidak diubah dari komputer ini. Situs hosting tidak dibuka.

## Perbaikan

Pembacaan tingkat isolasi mencoba `@@transaction_isolation`, lalu `@@tx_isolation` bila variabel pertama tidak ada. Kegagalan kedua variabel tidak lagi menggagalkan penyusunan papan. Transaksi pembacaan tetap dibuka.

## Tes

- Pint pada `ReportFlight.php` dan tes isolasi lulus.
- PHPUnit `BoardSnapshotIsolationTest` pada `sukmades_testing`: 2 lulus, 6 assertion.
- PHPUnit penuh tidak dijalankan. Peramban hosting tidak dibuka.

Tidak ditemukan salah hitung pada tes yang dijalankan.
