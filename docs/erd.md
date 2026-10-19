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
    follow_ups ||--o{ follow_up_events : linimasa
    follow_ups ||--o{ follow_up_files : bukti
    users ||--o{ follow_ups : pic
    users ||--o{ internal_notifications : pemberitahuan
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
    survey_outbox_events ||--o| feedback_ingest_receipts : masukan
    survey_submissions ||--o{ feedback_cases : komentar
    survey_answers ||--o| feedback_cases : alasan
    territories ||--o{ feedback_cases : unit
    survey_configurations ||--o{ feedback_cases : konfigurasi
    follow_ups ||--o{ feedback_cases : tautan
    users ||--o{ feedback_cases : petugas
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
- `instrument_versions.release_slot` unik untuk `spkp` dan `spak`. Slot dipasang oleh pemasang instrumen, bukan oleh nama tampilan atau id 1/2. Status `frozen` adalah rilis aktif. `source_verification` terpisah dari status dan dari `instruments.verification_status`: `unverified`, `owner_recorded`, atau `regulator_matched`. Persetujuan pemilik tidak mengisi `regulator_matched`. `scoring_policy` bawaan `one-question-per-element`. `cloned_from_id` menandai revisi. Arsip mengosongkan slot dan tidak menghapus jawaban.
- `instrument_packages` menyimpan `coverage_status` (`complete`, `partial`, `uncertain`) dan `membership_basis` (`official_active`, `answers`, `anchor`). Anggota unik pada paket dan versi, serta pada paket dan posisi.
- `survey_submissions` tidak unik pada pasangan konfigurasi dan responden. Indeks pada pasangan itu tidak unik. Tiap pengiriman menyimpan snapshot jenis kelamin, usia, pendidikan, dan pekerjaan. Pengiriman baru juga menyimpan kode kecamatan, kode desa, `profile_source`, `instrument_package_id`, dan `answer_coverage`. Baris historis yang tidak diketahui tetap null. `survey_answers.instrument_version_id` menunjuk versi pertanyaan yang dijawab.
- Jeda dan publikasi hasil menolak selama permission D-014 belum dipasang pada role.
- Dokumen pendukung disimpan di disk privat `local`, paling besar 5.120 KB, jenis pdf, jpeg, png, atau webp.
- `operational_audits` terpisah dari `access_audit_logs`. Keduanya menyimpan `module`, `result` (`berhasil`, `gagal`, atau `ditolak`), dan `correlation_id` 32 karakter heksadesimal. Keduanya tidak menyimpan NIK, sandi, token URL, atau profil mentah. Halaman tidak mengubah atau menghapus baris. `audit_exports` menyimpan peminta, jenis, status, filter, path privat, jumlah baris, dan `expires_at`. Tidak ada perintah yang menghapus jejak. `faq_categories` menyimpan nama dan urutan. `faqs` menyimpan pertanyaan, jawaban HTML yang sudah dibersihkan, urutan, status `draft`, `published`, atau `archived`, serta waktu terbit dan arsip. Halaman publik hanya membaca status terbit. Contoh fixture tidak disalin ke tabel ini. `visit_events` menyimpan identitas kejadian, waktu, kategori rute, id wilayah atau nol untuk halaman global, serta hash penanda sesi dan peramban bila cookie dikembalikan. Tabel itu tidak menyimpan URL, token, query, NIK, biodata, IP, atau user agent. `visit_daily` dan `visit_presence` adalah agregat idempotent. Jejak rinci dihapus setelah 30 hari. Agregat dihapus setelah 13 bulan.
- `review_submissions` dapat menunjuk `standard_revision_id` atau `survey_configuration_id`. Peninjau tidak boleh sama dengan pengaju.
- `respondents.lookup_key` unik dan berupa HMAC. NIK hanya disimpan sebagai ciphertext. `proof_status` bawaan skema tetap `unproven`. Pengiriman yang menyimpan NIK menandai `proven`: kolom itu artinya NIK tersimpan, bukan bukti pemilik. Respons lookup publik tetap `tidak_dibuktikan`.
- Nama, telepon, dan alamat profil disimpan terenkripsi. Sumber field ada di `field_sources`. Pelengkapan manual tidak menjadi data terverifikasi.
- `survey_participation_guards` unik pada `(survey_configuration_id, respondent_id)` untuk cooldown dan partisipasi.
- `survey_answers` unik pada `(survey_submission_id, instrument_question_id)`.
- `survey_idempotency_keys.idempotency_key` unik. Kunci yang sama pada konteks yang sama mengembalikan receipt lama, termasuk setelah periode berakhir. Konteks atau muatan berbeda ditolak. `context_hash` mengikat konfigurasi, kunci HMAC responden, paket, dan layanan. NIK mentah tidak masuk hash atau payload.
- `survey_outbox_events` boleh lebih dari satu per pengiriman. Unik pada `(survey_submission_id, sequence)`. Payload hanya memuat pengenal, tanpa NIK.
- `survey_projection_receipts` unik pada `(survey_outbox_event_id, projection)`.
- `feedback_cases.source_key` unik. Nilainya `comment:{submission}` atau `reason:{answer}`. Tidak ada kolom salinan komentar atau alasan. `territory_id` adalah unit layanan konfigurasi, bukan domisili responden. Status penanganan, kategori, prioritas, petugas, catatan, dan tautan tindak lanjut boleh berubah. Teks sumber tidak. `source_invalidated_at` menandai sumber yang dibatalkan. Menutup atau mengarsipkan case tidak mengubah status pengiriman atau indeks. Menyelesaikan tugas menandai case terkait yang masih baru, ditriase, atau ditautkan menjadi selesai. Membuka kembali tugas mengembalikan case yang selesai karena tugas itu ke status ditautkan. Komentar, alasan, dan kontribusi skor tidak diubah. `feedback_ingest_receipts` unik pada `survey_outbox_event_id`. `feedback_backfill_cursors` menyimpan pos pemeriksaan satu baris.
- `follow_ups.lock_version` naik pada tiap catatan progres atau perpindahan status. Status tersimpan `open`, `assigned`, `in_progress`, `pending_verification`, `completed`, dan `reopened`. Migrasi memetakan `closed` menjadi `completed` dan menulis `follow_up_events` berjenis `migrated`, dengan status lama pada `from_status`. `due_on` adalah tanggal kalender WIB. `follow_up_files.path` ada di disk privat `local` dan harus berawalan `follow-up-files/{id}/`. `internal_notifications` hanya dibaca di dalam aplikasi.
- Ringkasan harian unik pada tanggal bisnis WIB, konfigurasi, unit, layanan, versi instrumen, dan unsur. Tidak ada kolom responden unik harian.
- `survey_report_respondents` menyimpan responden yang masih punya pengiriman valid pada satu konfigurasi. `survey_participation_guards.counted_at` tetap menjadi peserta kuota dan tidak dikosongkan oleh pembatalan.
- `report_snapshots` menyimpan cutoff, versi skor, versi proyeksi, dan payload agregat tanpa identitas. Payload juga menyimpan filter, cakupan wilayah, versi instrumen, watermark, dan definisi metrik. Baris lama tidak diubah ketika agregat bergerak. D-014 tetap terbuka untuk role selain Super Admin. D-037 memberi Super Admin izin menerbitkan cuplikan.
- `export_files` menyimpan cakupan wilayah, filter, cutoff, proyeksi, payload as-of, jalur berkas, dan `expires_at`. Berkas ada di disk privat `exports` yang tidak dilayani lewat URL bertanda tangan. Masa berlaku tujuh hari. `exports:purge` menghapus berkas yang lewat waktu itu.
- `domicile_areas` menyimpan katalog alamat nasional untuk dropdown biodata. Kode adalah kunci, `parent_code` menautkan kabupaten ke provinsi, kecamatan ke kabupaten, dan desa ke kecamatan. Tabel ini bukan `territories` dan tidak menentukan layanan yang dinilai.
- `respondent_educations` dan `respondent_occupations` menyimpan kode serta nama untuk dropdown pendidikan dan pekerjaan.
- `respondent_profiles` menyimpan `province_code`, `regency_code`, `district_code`, dan `village_code` di samping nama wilayah yang sudah ada.
- `services.complaint_officer` menyimpan nama petugas pengaduan. SOP, SK pengaduan, dan rekognisi menyimpan nama berkas asli serta jalur di disk privat `local`. SOP dan SK hanya pdf. Rekognisi menerima pdf, jpeg, png, atau webp. Batas masing-masing 5.120 KB. Unduhan memeriksa ulang `services.view`.
