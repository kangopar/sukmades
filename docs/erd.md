# ERD SUKMADES

Skema ini mencakup master Tahap 4B, pengiriman Tahap 5A, agregasi Tahap 5B, serta cuplikan laporan Tahap 6.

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
    instrument_versions ||--o{ survey_configurations : versi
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
- Menyimpan konfigurasi membuat halaman survei dapat diakses. Penghapusan konfigurasi mengisi `deleted_at` dan tidak menghapus baris. Instrumen tidak dibekukan hanya karena konfigurasi disimpan. Instrumen draf tidak menjadi dasar indeks resmi.
- Konfigurasi milik desa atau kelurahan. Membuka halaman survei tidak mengubah `result_publication_status`.
- Jeda dan publikasi hasil menolak selama permission D-014 belum dipasang pada role.
- Dokumen pendukung disimpan di disk privat `local`, paling besar 5.120 KB, jenis pdf, jpeg, png, atau webp.
- `operational_audits` terpisah dari `access_audit_logs`. Keduanya tidak menyimpan NIK.
- `review_submissions` dapat menunjuk `standard_revision_id` atau `survey_configuration_id`. Peninjau tidak boleh sama dengan pengaju.
- `respondents.lookup_key` unik dan berupa HMAC. NIK hanya disimpan sebagai ciphertext. `proof_status` bawaan `unproven`.
- Nama, telepon, dan alamat profil disimpan terenkripsi. Sumber field ada di `field_sources`. Pelengkapan manual tidak menjadi data terverifikasi.
- `survey_participation_guards` unik pada `(survey_configuration_id, respondent_id)` untuk cooldown dan partisipasi.
- `survey_submissions` tidak unik pada pasangan konfigurasi dan responden. Indeks pada pasangan itu tidak unik. Tiap pengiriman menyimpan snapshot jenis kelamin, usia, pendidikan, dan pekerjaan.
- `survey_answers` unik pada `(survey_submission_id, instrument_question_id)`.
- `survey_idempotency_keys.idempotency_key` unik. Payload berbeda pada kunci yang sama ditolak.
- `survey_outbox_events` boleh lebih dari satu per pengiriman. Unik pada `(survey_submission_id, sequence)`. Payload hanya memuat pengenal, tanpa NIK.
- `survey_projection_receipts` unik pada `(survey_outbox_event_id, projection)`.
- Ringkasan harian unik pada tanggal bisnis WIB, konfigurasi, unit, layanan, versi instrumen, dan unsur. Tidak ada kolom responden unik harian.
- `survey_report_respondents` menyimpan responden yang masih punya pengiriman valid pada satu konfigurasi. `survey_participation_guards.counted_at` tetap menjadi peserta kuota dan tidak dikosongkan oleh pembatalan.
- `report_snapshots` menyimpan cutoff, versi skor, versi proyeksi, dan payload agregat tanpa identitas. `published_at` tetap kosong selama permission D-014 belum dipasang.
- `export_files` menyimpan cakupan wilayah, cutoff, proyeksi, dan jalur berkas. Berkas ada di disk `exports` yang tidak dilayani lewat URL bertanda tangan.
- `domicile_areas` menyimpan katalog alamat nasional untuk dropdown biodata. Kode adalah kunci, `parent_code` menautkan kabupaten ke provinsi, kecamatan ke kabupaten, dan desa ke kecamatan. Tabel ini bukan `territories` dan tidak menentukan layanan yang dinilai.
- `respondent_educations` dan `respondent_occupations` menyimpan kode serta nama untuk dropdown pendidikan dan pekerjaan.
- `respondent_profiles` menyimpan `province_code`, `regency_code`, `district_code`, dan `village_code` di samping nama wilayah yang sudah ada.
- `services.complaint_officer` menyimpan nama petugas pengaduan. SOP, SK pengaduan, dan rekognisi menyimpan nama berkas asli serta jalur di disk privat `local`. SOP dan SK hanya pdf. Rekognisi menerima pdf, jpeg, png, atau webp. Batas masing-masing 5.120 KB. Unduhan memeriksa ulang `services.view`.
