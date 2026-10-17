# ERD SUKMADES

Skema ini mencakup master Tahap 4B, pengiriman Tahap 5A, agregasi Tahap 5B, cuplikan laporan Tahap 6, dan paket instrumen Tahap 7B.

Waktu bisnis memakai kalender `Asia/Jakarta`. Timestamp disimpan UTC. `starts_at` adalah 00.00 WIB pada `starts_on`. `ends_exclusive_at` adalah 00.00 WIB pada hari setelah `ends_on`.

## Relasi

```mermaid
erDiagram
    territories ||--o{ territories : induk
    territories ||--o{ territory_source_codes : kode
    territories ||--o{ services : unit
    service_types ||--o{ services : jenis
    services ||--o{ standard_revisions : revisi
    standard_revisions ||--|{ standard_components : komponen
    instruments ||--o{ instrument_versions : versi
    instrument_versions ||--o{ instrument_elements : unsur
    instrument_elements ||--o{ instrument_questions : pertanyaan
    instrument_questions ||--|{ instrument_options : opsi
    territories ||--o{ survey_configurations : konfigurasi
    instrument_versions ||--o{ survey_configurations : jangkar
    instrument_packages ||--o{ instrument_package_members : anggota
    instrument_versions ||--o{ instrument_package_members : versi
    instrument_packages ||--o{ survey_configurations : paket
    instrument_packages ||--o{ survey_submissions : paket
    instrument_versions ||--o{ survey_answers : versi
    survey_configurations ||--o{ survey_configuration_services : cakupan
    services ||--o{ survey_configuration_services : layanan
    standard_revisions ||--o{ survey_configuration_services : standar
    territories ||--o{ supporting_documents : dokumen
    territories ||--o{ follow_ups : tindak_lanjut
    territories ||--o{ operational_audits : audit
    users ||--o{ operational_audits : aktor
    respondents ||--|| respondent_profiles : profil
    respondents ||--o{ survey_participation_guards : guard
    survey_configurations ||--o{ survey_participation_guards : partisipasi
    survey_configurations ||--o{ survey_submissions : pengiriman
    respondents ||--o{ survey_submissions : responden
    services ||--o{ survey_submissions : layanan
    survey_submissions ||--|{ survey_answers : jawaban
    survey_submissions ||--|| survey_idempotency_keys : idempotency
    survey_submissions ||--o{ survey_outbox_events : peristiwa
    survey_outbox_events ||--o| survey_projection_receipts : receipt
    survey_configurations ||--o{ survey_element_daily_summaries : ringkasan
    instrument_elements ||--o{ survey_element_daily_summaries : unsur
    survey_configurations ||--o{ survey_report_respondents : laporan
    respondents ||--o{ survey_report_respondents : responden
```

## Aturan

- `users.username` unik, huruf kecil, pola `a-z`, angka, dan garis bawah.
- `territories` unik pada `(source, kind, code)`. Sumber bawaan `internal`. `is_active` menandai desa atau kelurahan yang masih dipakai; nilai bawaan aktif. Indeks wilayah operasional hanya menampilkan desa dan kelurahan.
- `territory_source_codes` unik pada `(source, kind, source_code)`.
- Layanan milik desa atau kelurahan. Arsip massal gagal seluruhnya bila ada satu id di luar cakupan.
- Standar memakai 14 komponen dari katalog UU 25/2009 Pasal 21. Isi yang sudah diajukan atau terbit tidak diubah di tempat. Revisi baru menyalin revisi terbit.
- Opsi pertanyaan punya `position` dan `normalized_score` 1 sampai 4. `weight` boleh null. D-012 belum dikunci.
- Menyimpan konfigurasi baru membekukan paket dari slot rilis `spkp` dan `spak` yang sedang aktif, lalu menyimpan `instrument_package_id`. `instrument_version_id` hanya jangkar urutan pertama, bukan seluruh paket. Perubahan paket membutuhkan konfigurasi atau versi baru. Konfigurasi yang sudah terpakai tidak mengganti paket atau layanan historis. Penghapusan mengisi `deleted_at`: submit baru berhenti, sedangkan worker proyeksi dan laporan membaca baris arsip lewat `forProjection` atau `forAuthorizedHistory` setelah izin wilayah. Membuka halaman survei tidak menulis katalog dan tidak mengubah `result_publication_status`.
- `instrument_versions.release_slot` unik untuk `spkp` dan `spak`. Slot dipasang oleh pemasang instrumen, bukan oleh nama tampilan atau id 1/2.
- `instrument_packages` menyimpan `coverage_status` (`complete`, `partial`, `uncertain`) dan `membership_basis` (`official_active`, `answers`, `anchor`). Anggota unik pada paket dan versi, serta pada paket dan posisi.
- `survey_submissions` tidak unik pada pasangan konfigurasi dan responden. Indeks pada pasangan itu tidak unik. Tiap pengiriman menyimpan snapshot jenis kelamin, usia, pendidikan, dan pekerjaan. Pengiriman baru juga menyimpan kode kecamatan, kode desa, `profile_source`, `instrument_package_id`, dan `answer_coverage`. Baris historis yang tidak diketahui tetap null. `survey_answers.instrument_version_id` menunjuk versi pertanyaan yang dijawab.
- Jeda dan publikasi hasil menolak selama permission D-014 belum dipasang pada role.
- Dokumen pendukung disimpan di disk privat `local`, paling besar 5.120 KB, jenis pdf, jpeg, png, atau webp.
- `operational_audits` terpisah dari `access_audit_logs`. Keduanya tidak menyimpan NIK.
- `review_submissions` dapat menunjuk `standard_revision_id` atau `survey_configuration_id`. Peninjau tidak boleh sama dengan pengaju.
- `respondents.lookup_key` unik dan berupa HMAC. NIK hanya disimpan sebagai ciphertext. `proof_status` bawaan skema tetap `unproven`. Pengiriman yang menyimpan NIK menandai `proven`: kolom itu artinya NIK tersimpan, bukan bukti pemilik. Respons lookup publik tetap `tidak_dibuktikan`.
- Nama, telepon, dan alamat profil disimpan terenkripsi. Sumber field ada di `field_sources`. Pelengkapan manual tidak menjadi data terverifikasi.
- `survey_participation_guards` unik pada `(survey_configuration_id, respondent_id)` untuk cooldown dan partisipasi.
- `survey_answers` unik pada `(survey_submission_id, instrument_question_id)`.
- `survey_idempotency_keys.idempotency_key` unik. Kunci yang sama pada konteks yang sama mengembalikan receipt lama, termasuk setelah periode berakhir. Konteks atau muatan berbeda ditolak. `context_hash` mengikat konfigurasi, kunci HMAC responden, paket, dan layanan. NIK mentah tidak masuk hash atau payload.
- `survey_outbox_events` boleh lebih dari satu per pengiriman. Unik pada `(survey_submission_id, sequence)`. Payload hanya memuat pengenal, tanpa NIK.
- `survey_projection_receipts` unik pada `(survey_outbox_event_id, projection)`.
- Ringkasan harian unik pada tanggal bisnis WIB, konfigurasi, unit, layanan, versi instrumen, dan unsur. Tidak ada kolom responden unik harian.
- `survey_report_respondents` menyimpan responden yang masih punya pengiriman valid pada satu konfigurasi. `survey_participation_guards.counted_at` tetap menjadi peserta kuota dan tidak dikosongkan oleh pembatalan.
- `report_snapshots` menyimpan cutoff, versi skor, versi proyeksi, dan payload agregat tanpa identitas. Payload juga menyimpan filter, cakupan wilayah, versi instrumen, watermark, dan definisi metrik. Baris lama tidak diubah ketika agregat bergerak. `published_at` tetap kosong selama permission D-014 belum dipasang.
- `export_files` menyimpan cakupan wilayah, filter, cutoff, proyeksi, payload as-of, jalur berkas, dan `expires_at`. Berkas ada di disk privat `exports` yang tidak dilayani lewat URL bertanda tangan. Masa berlaku tujuh hari. `exports:purge` menghapus berkas yang lewat waktu itu.
- `domicile_areas` menyimpan katalog alamat nasional untuk dropdown biodata. Kode adalah kunci, `parent_code` menautkan kabupaten ke provinsi, kecamatan ke kabupaten, dan desa ke kecamatan. Tabel ini bukan `territories` dan tidak menentukan layanan yang dinilai.
- `respondent_educations` dan `respondent_occupations` menyimpan kode serta nama untuk dropdown pendidikan dan pekerjaan.
- `respondent_profiles` menyimpan `province_code`, `regency_code`, `district_code`, dan `village_code` di samping nama wilayah yang sudah ada.
- `services.complaint_officer` menyimpan nama petugas pengaduan. SOP, SK pengaduan, dan rekognisi menyimpan nama berkas asli serta jalur di disk privat `local`. SOP dan SK hanya pdf. Rekognisi menerima pdf, jpeg, png, atau webp. Batas masing-masing 5.120 KB. Unduhan memeriksa ulang `services.view`.
